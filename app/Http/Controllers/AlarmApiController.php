<?php

namespace App\Http\Controllers;

use App\Models\AlarmLog;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlarmApiController extends Controller
{
    public function poll(Request $request, string $unit): JsonResponse
    {
        $units = config('alarm.units', []);

        if (! array_key_exists($unit, $units)) {
            return response()->json([
                'error' => 'Unit tidak valid. Unit tersedia: ' . implode(', ', array_keys($units)),
            ], 404);
        }

        $unitConfig = $units[$unit];
        $sourceTable = $unitConfig['source_table'];
        $keyColumn = $unitConfig['key_column'];
        $dateColumn = $unitConfig['date_column'];
        $timeColumn = $unitConfig['time_column'] ?? null;
        $doctorColumn = $unitConfig['doctor_column'] ?? null;
        $infoColumn = $unitConfig['info_column'] ?? null;

        // 1 & 2. Deteksi anti-join dan catat baris baru ke alarm_log
        AlarmLog::detectUnrecorded($unit);

        $now = Carbon::now();

        $doctorSelect = $doctorColumn
            ? DB::raw("COALESCE(NULLIF(d.nm_dokter, ''), NULLIF(drp.nm_dokter, ''), '-') as nama_dokter")
            : DB::raw("COALESCE(NULLIF(drp.nm_dokter, ''), '-') as nama_dokter");

        $racikanSelect = $unit === 'apotek'
            ? DB::raw('EXISTS (SELECT 1 FROM resep_dokter_racikan rr WHERE rr.no_resep = a.kode_permintaan) as is_racikan')
            : DB::raw('0 as is_racikan');

        // 3. Ambil seluruh alarm aktif (waktu_ack IS NULL) untuk unit ini
        $selectCols = [
            'a.id',
            'a.kode_permintaan',
            'a.no_rawat',
            'a.revisi_count',
            'a.waktu_terdeteksi',
            DB::raw("COALESCE(ps.nm_pasien, '-') as nama_pasien"),
            $doctorSelect,
            $racikanSelect,
            DB::raw("COALESCE(NULLIF(p.status, ''), rp.status_lanjut, '') as raw_jenis_rawat"),
        ];

        if ($infoColumn && $infoColumn !== 'status') {
            $selectCols[] = DB::raw('p.' . $infoColumn . ' as keterangan');
        } else {
            $selectCols[] = DB::raw("'' as keterangan");
        }

        if ($timeColumn) {
            $selectCols[] = DB::raw('p.' . $timeColumn . ' as jam');
        } else {
            $selectCols[] = DB::raw("'' as jam");
        }

        $activeQuery = DB::connection('khanza')
            ->table('alarm_log as a')
            ->leftJoin($sourceTable . ' as p', 'p.' . $keyColumn, '=', 'a.kode_permintaan')
            ->leftJoin('reg_periksa as rp', 'rp.no_rawat', '=', 'a.no_rawat')
            ->leftJoin('pasien as ps', 'ps.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->leftJoin('dokter as drp', 'drp.kd_dokter', '=', 'rp.kd_dokter')
            ->where('a.jenis', $unit)
            ->whereNull('a.waktu_ack')
            ->orderBy('a.waktu_terdeteksi', 'asc');

        if ($doctorColumn) {
            $activeQuery->leftJoin('dokter as d', 'd.kd_dokter', '=', 'p.' . $doctorColumn);
        }

        $active = $activeQuery
            ->select($selectCols)
            ->get()
            ->map(function ($row) {
                $row->jenis_rawat = AlarmLog::formatJenisRawat($row->raw_jenis_rawat);
                $row->is_racikan = (bool) ($row->is_racikan ?? false);
                $row->revisi_count = (int) ($row->revisi_count ?? 0);
                unset($row->raw_jenis_rawat);
                return $row;
            });

        $today = Carbon::today()->toDateString();
        $history = AlarmLog::fetchHistoryByDate($unit, $today, 300);

        return response()->json([
            'unit' => $unit,
            'polled_at' => $now->toIso8601String(),
            'active' => $active,
            'history' => $history,
        ]);
    }

    public function history(Request $request, string $unit): JsonResponse
    {
        $units = config('alarm.units', []);

        if (! array_key_exists($unit, $units)) {
            return response()->json([
                'error' => 'Unit tidak valid. Unit tersedia: ' . implode(', ', array_keys($units)),
            ], 404);
        }

        $today = Carbon::today()->toDateString();
        $dateParam = trim((string) $request->query('date', $today));

        if ($dateParam === '') {
            $dateParam = $today;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam) !== 1) {
            return response()->json([
                'error' => 'Format tanggal harus YYYY-MM-DD.',
            ], 422);
        }

        try {
            $parsed = Carbon::createFromFormat('!Y-m-d', $dateParam);
            if (! $parsed || $parsed->format('Y-m-d') !== $dateParam) {
                throw new \InvalidArgumentException('Tanggal tidak valid');
            }
        } catch (\Throwable) {
            return response()->json([
                'error' => 'Tanggal tidak valid.',
            ], 422);
        }

        if ($dateParam === $today) {
            AlarmLog::detectUnrecorded($unit);
        }

        $history = AlarmLog::fetchHistoryByDate($unit, $dateParam, 300);

        return response()->json([
            'unit' => $unit,
            'date' => $dateParam,
            'is_today' => $dateParam === $today,
            'count' => $history->count(),
            'history' => $history,
        ]);
    }

    public function ack(Request $request, int $id): JsonResponse
    {
        $alarm = AlarmLog::find($id);

        if (! $alarm) {
            return response()->json(['error' => 'Alarm tidak ditemukan'], 404);
        }

        // Idempotent: hanya update jika belum di-ack
        if (is_null($alarm->waktu_ack)) {
            $updateData = ['waktu_ack' => Carbon::now()];
            if ($alarm->jenis === 'apotek') {
                $updateData['item_count'] = AlarmLog::countResepItems((string) $alarm->kode_permintaan);
            }
            $alarm->update($updateData);
        }

        return response()->json([
            'success' => true,
            'id' => $alarm->id,
            'waktu_ack' => $alarm->waktu_ack?->toIso8601String(),
        ]);
    }
}

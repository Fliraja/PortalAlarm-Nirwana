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
        $infoColumn = $unitConfig['info_column'] ?? null;

        // 1 & 2. Deteksi anti-join dan catat baris baru ke alarm_log
        AlarmLog::detectUnrecorded($unit);

        $now = Carbon::now();

        // 3. Ambil seluruh alarm aktif (waktu_ack IS NULL) untuk unit ini
        $selectCols = [
            'a.id',
            'a.kode_permintaan',
            'a.no_rawat',
            'a.waktu_terdeteksi',
            DB::raw("COALESCE(ps.nm_pasien, '-') as nama_pasien"),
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

        $active = DB::connection('khanza')
            ->table('alarm_log as a')
            ->leftJoin($sourceTable . ' as p', 'p.' . $keyColumn, '=', 'a.kode_permintaan')
            ->leftJoin('reg_periksa as rp', 'rp.no_rawat', '=', 'a.no_rawat')
            ->leftJoin('pasien as ps', 'ps.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->where('a.jenis', $unit)
            ->whereNull('a.waktu_ack')
            ->orderBy('a.waktu_terdeteksi', 'asc')
            ->select($selectCols)
            ->get()
            ->map(function ($row) {
                $row->jenis_rawat = $this->formatJenisRawat($row->raw_jenis_rawat);
                unset($row->raw_jenis_rawat);
                return $row;
            });

        $today = Carbon::today()->toDateString();
        $history = DB::connection('khanza')
            ->table('alarm_log as a')
            ->leftJoin($sourceTable . ' as p', 'p.' . $keyColumn, '=', 'a.kode_permintaan')
            ->leftJoin('reg_periksa as rp', 'rp.no_rawat', '=', 'a.no_rawat')
            ->leftJoin('pasien as ps', 'ps.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->where('a.jenis', $unit)
            ->whereDate('a.waktu_terdeteksi', $today)
            ->orderBy('a.waktu_terdeteksi', 'desc')
            ->take(50)
            ->select([
                'a.id',
                'a.kode_permintaan',
                'a.no_rawat',
                'a.waktu_terdeteksi',
                'a.waktu_ack',
                DB::raw("COALESCE(ps.nm_pasien, '-') as nama_pasien"),
                DB::raw("COALESCE(NULLIF(p.status, ''), rp.status_lanjut, '') as raw_jenis_rawat"),
            ])
            ->get()
            ->map(function ($row) {
                return [
                    'id' => $row->id,
                    'kode_permintaan' => (string) $row->kode_permintaan,
                    'no_rawat' => (string) $row->no_rawat,
                    'nama_pasien' => (string) ($row->nama_pasien ?? '-'),
                    'jenis_rawat' => $this->formatJenisRawat($row->raw_jenis_rawat),
                    'waktu_masuk' => $row->waktu_terdeteksi ? Carbon::parse($row->waktu_terdeteksi)->format('H:i:s') : '-',
                    'waktu_selesai' => $row->waktu_ack ? Carbon::parse($row->waktu_ack)->format('H:i:s') : '-',
                    'is_ack' => ! is_null($row->waktu_ack),
                ];
            });

        return response()->json([
            'unit' => $unit,
            'polled_at' => $now->toIso8601String(),
            'active' => $active,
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
            $alarm->update(['waktu_ack' => Carbon::now()]);
        }

        return response()->json([
            'success' => true,
            'id' => $alarm->id,
            'waktu_ack' => $alarm->waktu_ack?->toIso8601String(),
        ]);
    }

    private function formatJenisRawat(?string $value): string
    {
        $normalized = strtolower(trim((string) $value));

        return match ($normalized) {
            'ralan' => 'Ralan',
            'ranap' => 'Ranap',
            default => '-',
        };
    }
}

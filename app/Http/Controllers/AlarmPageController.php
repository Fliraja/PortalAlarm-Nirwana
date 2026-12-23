<?php

namespace App\Http\Controllers;

use App\Models\AlarmLog;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlarmPageController extends Controller
{
    public function show(Request $request, string $unit): View|RedirectResponse
    {
        $units = config('alarm.units', []);

        if (! array_key_exists($unit, $units)) {
            abort(404, 'Unit tidak ditemukan');
        }

        $unitConfig = $units[$unit];
        $sourceTable = $unitConfig['source_table'];
        $keyColumn = $unitConfig['key_column'];
        $doctorColumn = $unitConfig['doctor_column'] ?? null;
        $pollInterval = config('alarm.poll_interval_ms', 5000);

        $today = Carbon::today()->toDateString();
        $requestedDate = trim((string) $request->query('date', $today));
        $selectedDate = $today;
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate) === 1) {
            try {
                $parsed = Carbon::createFromFormat('!Y-m-d', $requestedDate);
                if ($parsed && $parsed->format('Y-m-d') === $requestedDate) {
                    $selectedDate = $requestedDate;
                }
            } catch (\Throwable) {
                $selectedDate = $today;
            }
        }

        // Deteksi order baru hari ini sebelum render halaman awal
        AlarmLog::detectUnrecorded($unit);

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

        $doctorSelect = $doctorColumn
            ? DB::raw("COALESCE(NULLIF(d.nm_dokter, ''), NULLIF(drp.nm_dokter, ''), '-') as nama_dokter")
            : DB::raw("COALESCE(NULLIF(drp.nm_dokter, ''), '-') as nama_dokter");

        $racikanSelect = $unit === 'apotek'
            ? DB::raw('EXISTS (SELECT 1 FROM resep_dokter_racikan rr WHERE rr.no_resep = a.kode_permintaan) as is_racikan')
            : DB::raw('0 as is_racikan');

        $activeAlarms = $activeQuery
            ->select([
                'a.id',
                'a.kode_permintaan',
                'a.no_rawat',
                'a.revisi_count',
                'a.waktu_terdeteksi',
                'a.waktu_ack',
                DB::raw("COALESCE(ps.nm_pasien, '-') as nama_pasien"),
                $doctorSelect,
                $racikanSelect,
                DB::raw("COALESCE(NULLIF(p.status, ''), rp.status_lanjut, '') as raw_jenis_rawat"),
            ])
            ->get()
            ->map(function ($row) {
                $row->waktu_terdeteksi = $row->waktu_terdeteksi ? Carbon::parse($row->waktu_terdeteksi) : null;
                $row->jenis_rawat = AlarmLog::formatJenisRawat($row->raw_jenis_rawat);
                $row->is_racikan = (bool) ($row->is_racikan ?? false);
                $row->revisi_count = (int) ($row->revisi_count ?? 0);
                return $row;
            });

        $todayLogs = AlarmLog::fetchHistoryByDate($unit, $selectedDate, 300);

        $stats = [
            'active' => $activeAlarms->count(),
            'completed' => AlarmLog::where('jenis', $unit)
                ->whereDate('waktu_terdeteksi', $today)
                ->whereNotNull('waktu_ack')
                ->count(),
            'total_today' => AlarmLog::where('jenis', $unit)
                ->whereDate('waktu_terdeteksi', $today)
                ->count(),
        ];

        return view('alarm.page', [
            'unit' => $unit,
            'unitConfig' => $unitConfig,
            'pollInterval' => $pollInterval,
            'activeAlarms' => $activeAlarms,
            'todayLogs' => $todayLogs,
            'todayDate' => $today,
            'selectedDate' => $selectedDate,
            'stats' => $stats,
            'apotekPrint' => config('alarm.apotek_print', [
                'qz_enabled' => false,
                'qz_mode' => 'raw-raster',
                'printer_name' => 'XH-80UL',
                'paper_width_mm' => 80,
            ]),
        ]);
    }
}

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
        $pollInterval = config('alarm.poll_interval_ms', 5000);

        $today = Carbon::today()->toDateString();

        // Deteksi order baru sebelum render halaman awal
        AlarmLog::detectUnrecorded($unit);

        $activeAlarms = DB::connection('khanza')
            ->table('alarm_log as a')
            ->leftJoin($sourceTable . ' as p', 'p.' . $keyColumn, '=', 'a.kode_permintaan')
            ->leftJoin('reg_periksa as rp', 'rp.no_rawat', '=', 'a.no_rawat')
            ->leftJoin('pasien as ps', 'ps.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->where('a.jenis', $unit)
            ->whereNull('a.waktu_ack')
            ->orderBy('a.waktu_terdeteksi', 'asc')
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
                $row->waktu_terdeteksi = $row->waktu_terdeteksi ? Carbon::parse($row->waktu_terdeteksi) : null;
                $row->jenis_rawat = $this->formatJenisRawat($row->raw_jenis_rawat);
                return $row;
            });

        $todayLogs = DB::connection('khanza')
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
                $row->waktu_terdeteksi = $row->waktu_terdeteksi ? Carbon::parse($row->waktu_terdeteksi) : null;
                $row->waktu_ack = $row->waktu_ack ? Carbon::parse($row->waktu_ack) : null;
                $row->jenis_rawat = $this->formatJenisRawat($row->raw_jenis_rawat);
                return $row;
            });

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
            'stats' => $stats,
            'apotekPrint' => config('alarm.apotek_print', [
                'qz_enabled' => false,
                'qz_mode' => 'raw-raster',
                'printer_name' => 'XH-80UL',
                'paper_width_mm' => 80,
            ]),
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

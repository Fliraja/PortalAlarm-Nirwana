<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AlarmLog extends Model
{
    protected $connection = 'khanza';

    protected $table = 'alarm_log';

    protected $fillable = [
        'jenis',
        'kode_permintaan',
        'no_rawat',
        'waktu_terdeteksi',
        'waktu_ack',
    ];

    protected $casts = [
        'waktu_terdeteksi' => 'datetime',
        'waktu_ack' => 'datetime',
    ];

    /**
     * Hanya alarm yang belum di-acknowledge (waktu_ack masih NULL).
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereNull('waktu_ack');
    }

    /**
     * Filter berdasarkan unit: 'lab' | 'radiologi' | 'farmasi'.
     */
    public function scopeJenis(Builder $query, string $jenis): Builder
    {
        return $query->where('jenis', $jenis);
    }

    /**
     * Deteksi permintaan baru hari ini yang belum tercatat di alarm_log (anti-join).
     */
    public static function detectUnrecorded(string $unit): void
    {
        $units = config('alarm.units', []);
        if (! array_key_exists($unit, $units)) {
            return;
        }

        $unitConfig = $units[$unit];
        $sourceTable = $unitConfig['source_table'];
        $keyColumn = $unitConfig['key_column'];
        $dateColumn = $unitConfig['date_column'];

        $today = \Carbon\Carbon::today()->toDateString();
        $now = \Carbon\Carbon::now();

        $unrecorded = \Illuminate\Support\Facades\DB::connection('khanza')
            ->table($sourceTable . ' as p')
            ->leftJoin('alarm_log as a', function ($join) use ($unit, $keyColumn) {
                $join->on('a.kode_permintaan', '=', 'p.' . $keyColumn)
                    ->where('a.jenis', '=', $unit);
            })
            ->where('p.' . $dateColumn, $today)
            ->whereNull('a.id')
            ->select('p.' . $keyColumn . ' as kode_permintaan', 'p.no_rawat')
            ->distinct()
            ->get();

        if ($unrecorded->isNotEmpty()) {
            $insertData = [];
            foreach ($unrecorded as $row) {
                $insertData[] = [
                    'jenis' => $unit,
                    'kode_permintaan' => (string) $row->kode_permintaan,
                    'no_rawat' => (string) $row->no_rawat,
                    'waktu_terdeteksi' => $now,
                    'waktu_ack' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            \Illuminate\Support\Facades\DB::connection('khanza')->table('alarm_log')->insertOrIgnore($insertData);
        }
    }

    /**
     * Ambil daftar riwayat permintaan berdasarkan tanggal dari tabel sumber Khanza
     * (LEFT JOIN alarm_log), agar tanggal sebelum Portal Alarm aktif tetap muncul.
     *
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    public static function fetchHistoryByDate(string $unit, string $date, int $limit = 300): \Illuminate\Support\Collection
    {
        $units = config('alarm.units', []);
        if (! array_key_exists($unit, $units)) {
            return collect();
        }

        $unitConfig = $units[$unit];
        $sourceTable = $unitConfig['source_table'];
        $keyColumn = $unitConfig['key_column'];
        $dateColumn = $unitConfig['date_column'];
        $timeColumn = $unitConfig['time_column'] ?? null;
        $doctorColumn = $unitConfig['doctor_column'] ?? null;

        $db = \Illuminate\Support\Facades\DB::connection('khanza');

        $query = $db->table($sourceTable . ' as p')
            ->leftJoin('alarm_log as a', function ($join) use ($unit, $keyColumn) {
                $join->on('a.kode_permintaan', '=', 'p.' . $keyColumn)
                    ->where('a.jenis', '=', $unit);
            })
            ->leftJoin('reg_periksa as rp', 'rp.no_rawat', '=', 'p.no_rawat')
            ->leftJoin('pasien as ps', 'ps.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->leftJoin('dokter as drp', 'drp.kd_dokter', '=', 'rp.kd_dokter')
            ->where('p.' . $dateColumn, $date);

        if ($doctorColumn) {
            $query->leftJoin('dokter as d', 'd.kd_dokter', '=', 'p.' . $doctorColumn);
        }

        if ($timeColumn) {
            $query->orderByDesc('p.' . $timeColumn);
        }
        $query->orderByDesc('p.' . $keyColumn);

        $doctorSelect = $doctorColumn
            ? $db->raw("COALESCE(NULLIF(d.nm_dokter, ''), NULLIF(drp.nm_dokter, ''), '-') as nama_dokter")
            : $db->raw("COALESCE(NULLIF(drp.nm_dokter, ''), '-') as nama_dokter");

        return $query
            ->limit($limit)
            ->select([
                'a.id as alarm_id',
                $db->raw('p.' . $keyColumn . ' as kode_permintaan'),
                'p.no_rawat',
                'a.waktu_terdeteksi',
                'a.waktu_ack',
                $timeColumn ? $db->raw('p.' . $timeColumn . ' as jam_sumber') : $db->raw('NULL as jam_sumber'),
                $db->raw("COALESCE(ps.nm_pasien, '-') as nama_pasien"),
                $doctorSelect,
                $db->raw("COALESCE(NULLIF(p.status, ''), rp.status_lanjut, '') as raw_jenis_rawat"),
            ])
            ->get()
            ->map(function ($row): array {
                $hasAlarm = ! is_null($row->alarm_id);
                $isAck = ! is_null($row->waktu_ack);

                $waktuMasuk = '-';
                if (! empty($row->waktu_terdeteksi)) {
                    $waktuMasuk = \Carbon\Carbon::parse($row->waktu_terdeteksi)->format('H:i:s');
                } elseif (! empty($row->jam_sumber) && $row->jam_sumber !== '00:00:00') {
                    $waktuMasuk = substr((string) $row->jam_sumber, 0, 8);
                }

                $status = $isAck ? 'selesai' : ($hasAlarm ? 'menunggu' : 'arsip');

                return [
                    'id' => $hasAlarm ? (int) $row->alarm_id : null,
                    'kode_permintaan' => (string) $row->kode_permintaan,
                    'no_rawat' => (string) $row->no_rawat,
                    'nama_pasien' => (string) ($row->nama_pasien ?? '-'),
                    'nama_dokter' => (string) ($row->nama_dokter ?? '-'),
                    'jenis_rawat' => self::formatJenisRawat($row->raw_jenis_rawat),
                    'waktu_masuk' => $waktuMasuk,
                    'waktu_selesai' => $isAck ? \Carbon\Carbon::parse($row->waktu_ack)->format('H:i:s') : '-',
                    'status' => $status,
                    'is_ack' => $isAck,
                ];
            });
    }

    public static function formatJenisRawat(?string $value): string
    {
        $normalized = strtolower(trim((string) $value));

        return match ($normalized) {
            'ralan' => 'Ralan',
            'ranap' => 'Ranap',
            default => '-',
        };
    }
}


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
            ->whereDate('p.' . $dateColumn, $today)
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
}


<?php

namespace App\Support;

/**
 * Helper format resep racikan yang selaras dengan App\Support\RacikanFormat di RME-Nirwana.
 */
final class RacikanFormat
{
    private const SATUAN = [
        'puyer' => 'bungkus',
        'kapsul' => 'kapsul',
        'sirup' => 'botol',
        'salep' => 'pot',
    ];

    public static function satuan(?string $nmRacik): string
    {
        return self::SATUAN[strtolower(trim((string) $nmRacik))] ?? 'racikan';
    }

    public static function judul(?string $namaRacik, ?string $nmRacik): string
    {
        $nama = trim((string) $namaRacik);
        $metode = trim((string) $nmRacik);

        if ($nama === '') {
            return $metode !== '' ? $metode : 'Racikan';
        }

        if ($metode === '' || mb_strtolower($nama) === mb_strtolower($metode)) {
            return $nama;
        }

        return "{$nama} ({$metode})";
    }

    public static function takaranBahan(float $p1, float $p2, ?string $kandungan, ?string $kodeSat): string
    {
        $sat = trim((string) $kodeSat);
        $bagian = trim(self::pecahan($p1, $p2) . ($sat !== '' ? ' ' . $sat : ''));
        $kand = trim((string) $kandungan);

        if (preg_match('/^\d+(\.\d+)?$/', $kand) === 1 && (float) $kand > 0) {
            return self::angka((float) $kand) . ' mg, ' . $bagian;
        }

        return $bagian;
    }

    public static function pecahan(float $p1, float $p2): string
    {
        if ($p2 <= 0 || abs($p2 - 1.0) < 0.00001) {
            return self::angka($p1);
        }

        if ($p1 == floor($p1) && $p2 == floor($p2)) {
            return ((int) $p1) . '/' . ((int) $p2);
        }

        return self::angka($p1 / $p2);
    }

    public static function angka(float $n): string
    {
        if (abs($n - round($n)) < 0.00001) {
            return (string) (int) round($n);
        }

        return rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
    }
}

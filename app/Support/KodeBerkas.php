<?php

namespace App\Support;

/**
 * Kode berkas 12 karakter Crockford Base32 (tanpa I, L, O, U) yang identik
 * dengan App\Support\KodeBerkas di RME-Nirwana dan KodeBerkasRme di TTE.
 */
final class KodeBerkas
{
    public const ABJAD = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';

    public const PANJANG = 12;

    public static function baru(): string
    {
        $kode = '';
        $maks = strlen(self::ABJAD) - 1;
        for ($i = 0; $i < self::PANJANG; $i++) {
            $kode .= self::ABJAD[random_int(0, $maks)];
        }

        return $kode;
    }

    public static function normalkan(string $mentah): ?string
    {
        $kode = strtr(strtoupper((string) preg_replace('/[\s-]+/', '', $mentah)), ['I' => '1', 'L' => '1', 'O' => '0']);

        return preg_match('/^[' . self::ABJAD . ']{' . self::PANJANG . '}$/', $kode) === 1 ? $kode : null;
    }

    public static function tampil(string $token): string
    {
        return implode('-', str_split($token, 4));
    }
}

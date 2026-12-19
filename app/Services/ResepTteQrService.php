<?php

namespace App\Services;

use App\Support\GambarQr;
use App\Support\KodeBerkas;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ResepTteQrService
{
    public const JENIS_RESEP = 'resep_obat';

    /**
     * Hasilkan (atau ambil ulang) token & PNG Data URI QR TTE untuk satu resep obat
     * menggunakan tabel rme_dokumen tanpa mengubah struktur tabel.
     *
     * @param  Collection<int, object>  $nonRacikan
     * @param  Collection<int, object>  $racikan
     * @return array{data_uri: string, token: string, url: string}|null
     */
    public function untukResep(object $resep, Collection $nonRacikan, Collection $racikan): ?array
    {
        if (! config('alarm.apotek_print.tte_qr_enabled', false)) {
            return null;
        }

        $kdDokter = trim((string) ($resep->kd_dokter ?? ''));
        $noRawat = trim((string) ($resep->no_rawat ?? ''));
        if ($kdDokter === '' || $kdDokter === '-' || $noRawat === '') {
            return null;
        }

        $sidik = $this->hitungSidik($resep, $nonRacikan, $racikan);

        try {
            $token = $this->cariToken($noRawat, $sidik);

            if ($token === null) {
                $ditandaiPada = $this->parseWaktuPeresepan(
                    $resep->tgl_peresepan ?? null,
                    $resep->jam_peresepan ?? null
                );

                for ($attempt = 0; $attempt < 3 && $token === null; $attempt++) {
                    DB::connection('khanza')->table('rme_dokumen')->insertOrIgnore([
                        'token' => KodeBerkas::baru(),
                        'jenis' => self::JENIS_RESEP,
                        'no_rawat' => $noRawat,
                        'sidik' => $sidik,
                        'kd_dokter' => $kdDokter,
                        'ditandai_pada' => $ditandaiPada,
                        'dicetak_pada' => Carbon::now(),
                        'dicetak_oleh' => 'APOTEK',
                    ]);

                    $token = $this->cariToken($noRawat, $sidik);
                }
            }

            if ($token === null) {
                return null;
            }

            $baseUrl = rtrim((string) config('alarm.apotek_print.tte_qr_base_url', 'https://tte.rsunirwana.id/v/'), '/') . '/';
            $url = $baseUrl . $token;

            $dataUri = $this->renderQrDataUri($url);

            return [
                'data_uri' => $dataUri,
                'token' => $token,
                'url' => $url,
            ];
        } catch (\Throwable $e) {
            Log::warning('ResepTteQrService: gagal membuat QR TTE resep, fallback ke slot kosong', [
                'no_resep' => $resep->no_resep ?? null,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Hitung sidik SHA-1 isi resep (menyertakan no_resep agar beberapa resep dalam
     * satu no_rawat tidak bentrok pada unique index uq_rme_dokumen_versi).
     *
     * @param  Collection<int, object>  $nonRacikan
     * @param  Collection<int, object>  $racikan
     */
    public function hitungSidik(object $resep, Collection $nonRacikan, Collection $racikan): string
    {
        $barisNonRacik = $nonRacikan
            ->sortBy(fn ($item) => (string) ($item->kode_brng ?? ''))
            ->map(fn ($item) => sprintf(
                'U:%s:%s',
                trim((string) ($item->kode_brng ?? '')),
                number_format((float) ($item->jml ?? 0), 4, '.', '')
            ))
            ->values()
            ->all();

        $barisRacik = $racikan
            ->sortBy(fn ($item) => sprintf(
                '%04d:%s',
                (int) ($item->no_racik ?? 0),
                (string) ($item->kode_brng ?? '')
            ))
            ->map(fn ($item) => sprintf(
                'R:%s:%s:%s',
                trim((string) ($item->no_racik ?? '')),
                trim((string) ($item->kode_brng ?? '')),
                number_format((float) ($item->jml ?? 0), 4, '.', '')
            ))
            ->values()
            ->all();

        $elemen = array_merge([
            trim((string) ($resep->no_resep ?? '')),
            trim((string) ($resep->kd_dokter ?? '')),
            trim((string) ($resep->tgl_peresepan ?? '')),
            trim((string) ($resep->jam_peresepan ?? '')),
        ], $barisNonRacik, $barisRacik);

        return sha1(implode("\x1f", $elemen));
    }

    private function cariToken(string $noRawat, string $sidik): ?string
    {
        $token = DB::connection('khanza')
            ->table('rme_dokumen')
            ->where('jenis', self::JENIS_RESEP)
            ->where('no_rawat', $noRawat)
            ->where('sidik', $sidik)
            ->value('token');

        return is_string($token) && $token !== '' ? $token : null;
    }

    private function parseWaktuPeresepan(?string $tgl, ?string $jam): Carbon
    {
        if (! empty($tgl) && $tgl !== '0000-00-00') {
            $jamBersih = (! empty($jam) && $jam !== '00:00:00') ? $jam : '00:00:00';
            try {
                return Carbon::parse($tgl . ' ' . $jamBersih);
            } catch (\Throwable) {
                // fallback ke waktu sekarang
            }
        }

        return Carbon::now();
    }

    private function renderQrDataUri(string $url): string
    {
        try {
            return Cache::remember('tte_qr_img_' . sha1($url), 3600, fn () => GambarQr::pngDataUri($url));
        } catch (\Throwable) {
            return GambarQr::pngDataUri($url);
        }
    }
}

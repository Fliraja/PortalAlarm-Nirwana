<?php

namespace App\Http\Controllers;

use App\Services\ResepTteQrService;
use App\Support\RacikanFormat;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ResepPrintController extends Controller
{
    public function __construct(private ResepTteQrService $tteQrService) {}

    public function show(Request $request, string $noResep): View
    {
        $payload = $this->fetchResepPayload($noResep);
        $qzMode = $request->query('mode') === 'qz';

        return view('alarm.print-resep', [
            'kop' => $payload['kop'],
            'resep' => $payload['resep'],
            'items' => $payload['items'],
            'racikan' => $payload['racikan'],
            'tanggalResep' => $payload['tanggalResep'],
            'tteQr' => $payload['tteQr'],
            'autoprint' => ! $qzMode && $request->query('autoprint') !== '0',
            'qzMode' => $qzMode,
        ]);
    }

    public function data(string $noResep): JsonResponse
    {
        $payload = $this->fetchResepPayload($noResep);

        return response()->json([
            'kop' => $payload['kop'],
            'resep' => [
                'nm_pasien' => $payload['resep']->nm_pasien,
                'no_rkm_medis' => $payload['resep']->no_rkm_medis,
                'penanggung' => $payload['resep']->penanggung,
                'pemberi_resep' => $payload['resep']->pemberi_resep,
                'kd_dokter' => $payload['resep']->kd_dokter,
            ],
            'items' => $payload['items']->values()->all(),
            'racikan' => $payload['racikan']->values()->all(),
            'tanggal_resep' => $payload['tanggalResep'],
            'tte_qr_data_uri' => $payload['tteQr']['data_uri'] ?? null,
        ]);
    }

    public function pdf(Request $request, string $noResep): Response
    {
        $payload = $this->fetchResepPayload($noResep);

        $html = view('alarm.print-resep-pdf', [
            'kop' => $payload['kop'],
            'resep' => $payload['resep'],
            'items' => $payload['items'],
            'racikan' => $payload['racikan'],
            'tanggalResep' => $payload['tanggalResep'],
            'tteQr' => $payload['tteQr'],
        ])->render();

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();

        $safeRm = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $payload['resep']->no_rkm_medis) ?: 'resep';
        $safeDate = preg_replace('/[^0-9-]/', '', (string) $payload['tanggalResep']) ?: Carbon::today()->toDateString();
        $filename = "Resep_{$safeRm}_{$safeDate}.pdf";
        $disposition = $request->query('inline') === '1' ? 'inline' : 'attachment';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
            'Cache-Control' => 'no-store',
        ]);
    }

    /**
     * @return array{kop: array<string, string|null>, resep: object, items: \Illuminate\Support\Collection<int, array<string, mixed>>, tanggalResep: string, tteQr: array{data_uri: string, token: string, url: string}|null}
     */
    private function fetchResepPayload(string $noResep): array
    {
        $resep = DB::connection('khanza')
            ->table('resep_obat as ro')
            ->join('reg_periksa as rp', 'rp.no_rawat', '=', 'ro.no_rawat')
            ->join('pasien as p', 'p.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->leftJoin('penjab as pj', 'pj.kd_pj', '=', 'rp.kd_pj')
            ->leftJoin('dokter as d', 'd.kd_dokter', '=', 'ro.kd_dokter')
            ->where('ro.no_resep', $noResep)
            ->select([
                'ro.no_resep',
                'ro.no_rawat',
                'ro.tgl_peresepan',
                'ro.jam_peresepan',
                'p.nm_pasien',
                'rp.no_rkm_medis',
                DB::raw("COALESCE(pj.png_jawab, '-') as penanggung"),
                'ro.kd_dokter',
                DB::raw("COALESCE(d.nm_dokter, '-') as pemberi_resep"),
            ])
            ->first();

        if (! $resep) {
            abort(404, 'Resep tidak ditemukan');
        }

        $nonRacikan = DB::connection('khanza')
            ->table('resep_dokter as rd')
            ->join('databarang as db', 'db.kode_brng', '=', 'rd.kode_brng')
            ->where('rd.no_resep', $noResep)
            ->select([
                'rd.kode_brng',
                'db.nama_brng',
                'rd.jml',
                'db.kode_sat',
                'rd.aturan_pakai',
            ])
            ->get();

        $racikanHeaders = DB::connection('khanza')
            ->table('resep_dokter_racikan as rdr')
            ->leftJoin('metode_racik as mr', 'mr.kd_racik', '=', 'rdr.kd_racik')
            ->where('rdr.no_resep', $noResep)
            ->orderByRaw('CAST(rdr.no_racik AS UNSIGNED) ASC')
            ->select([
                'rdr.no_racik',
                'rdr.nama_racik',
                'rdr.kd_racik',
                'mr.nm_racik',
                'rdr.jml_dr',
                'rdr.aturan_pakai',
                'rdr.keterangan',
            ])
            ->get();

        $racikanDetailsRaw = DB::connection('khanza')
            ->table('resep_dokter_racikan_detail as rdrd')
            ->join('databarang as db', 'db.kode_brng', '=', 'rdrd.kode_brng')
            ->where('rdrd.no_resep', $noResep)
            ->orderByRaw('CAST(rdrd.no_racik AS UNSIGNED) ASC')
            ->orderBy('db.nama_brng', 'asc')
            ->select([
                'rdrd.no_racik',
                'rdrd.kode_brng',
                'db.nama_brng',
                'db.kode_sat',
                'rdrd.p1',
                'rdrd.p2',
                'rdrd.kandungan',
                'rdrd.jml',
            ])
            ->get();

        $items = $nonRacikan->values()->map(function ($item, int $index) {
            $aturan = trim((string) ($item->aturan_pakai ?? ''));
            if ($aturan === '-') {
                $aturan = '';
            }

            return [
                'no' => $index + 1,
                'nama_brng' => (string) $item->nama_brng,
                'jml_formatted' => RacikanFormat::angka((float) $item->jml),
                'kode_sat' => trim((string) ($item->kode_sat ?? '')),
                'aturan_pakai' => $aturan,
            ];
        });

        $detailsByNoRacik = $racikanDetailsRaw->groupBy(fn ($d) => (string) $d->no_racik);
        $handledNoRacik = [];

        $formatDetailList = static function ($detailCollection): array {
            return collect($detailCollection)->map(static function ($d): array {
                return [
                    'nama_brng' => trim((string) $d->nama_brng),
                    'takaran' => RacikanFormat::takaranBahan(
                        (float) ($d->p1 ?? 1),
                        (float) ($d->p2 ?? 1),
                        $d->kandungan ?? null,
                        $d->kode_sat ?? ''
                    ),
                    'jml_formatted' => RacikanFormat::angka((float) ($d->jml ?? 0)),
                    'kode_sat' => trim((string) ($d->kode_sat ?? '')),
                ];
            })->values()->all();
        };

        $racikanGroups = $racikanHeaders->map(function ($h) use ($detailsByNoRacik, &$handledNoRacik, $formatDetailList): array {
            $noRacik = (string) $h->no_racik;
            $handledNoRacik[] = $noRacik;

            $aturan = trim((string) ($h->aturan_pakai ?? ''));
            if ($aturan === '-') {
                $aturan = '';
            }

            $ket = trim((string) ($h->keterangan ?? ''));
            if ($ket === '-') {
                $ket = '';
            }

            return [
                'no_racik' => $noRacik,
                'judul' => RacikanFormat::judul($h->nama_racik ?? '', $h->nm_racik ?? ''),
                'jml_dr_formatted' => RacikanFormat::angka((float) ($h->jml_dr ?? 0)),
                'satuan_racik' => RacikanFormat::satuan($h->nm_racik ?? ''),
                'aturan_pakai' => $aturan,
                'keterangan' => $ket,
                'detail' => $formatDetailList($detailsByNoRacik->get($noRacik, collect())),
            ];
        });

        // Fallback: jika ada baris detail racikan yatim tanpa header, tetap tampilkan
        foreach ($detailsByNoRacik as $noRacik => $orphanDetails) {
            if (in_array((string) $noRacik, $handledNoRacik, true)) {
                continue;
            }
            $racikanGroups->push([
                'no_racik' => (string) $noRacik,
                'judul' => 'Racikan #' . $noRacik,
                'jml_dr_formatted' => '',
                'satuan_racik' => '',
                'aturan_pakai' => '',
                'keterangan' => '',
                'detail' => $formatDetailList($orphanDetails),
            ]);
        }

        $kop = $this->getHospitalKop();
        $tteQr = $this->tteQrService->untukResep($resep, $nonRacikan, $racikanDetailsRaw, $racikanHeaders);

        $tanggalResep = (! empty($resep->tgl_peresepan) && $resep->tgl_peresepan !== '0000-00-00')
            ? $resep->tgl_peresepan
            : Carbon::today()->toDateString();

        return [
            'kop' => $kop,
            'resep' => $resep,
            'items' => $items,
            'racikan' => $racikanGroups->values(),
            'tanggalResep' => $tanggalResep,
            'tteQr' => $tteQr,
        ];
    }

    private function formatJumlah(float $jml): string
    {
        if (abs($jml - round($jml)) < 0.00001) {
            return (string) (int) round($jml);
        }

        return rtrim(rtrim(number_format($jml, 2, '.', ''), '0'), '.');
    }

    /**
     * Ambil informasi kop & logo RS dari tabel setting Khanza (di-cache 1 jam).
     *
     * @return array<string, string|null>
     */
    private function getHospitalKop(): array
    {
        $resolver = function (): array {
            $setting = DB::connection('khanza')
                ->table('setting')
                ->select([
                    'nama_instansi',
                    'alamat_instansi',
                    'kabupaten',
                    'propinsi',
                    'kontak',
                    'email',
                    'logo',
                ])
                ->first();

            if (! $setting) {
                return [
                    'nama_instansi' => 'RUMAH SAKIT UMUM NIRWANA',
                    'alamat_lengkap' => '',
                    'kabupaten' => 'Banjarbaru',
                    'kontak' => '',
                    'email' => '',
                    'logo_data_uri' => null,
                ];
            }

            $alamatParts = array_filter([
                trim((string) ($setting->alamat_instansi ?? '')),
                trim((string) ($setting->kabupaten ?? '')),
                trim((string) ($setting->propinsi ?? '')),
            ], static fn (string $v): bool => $v !== '');

            $logoDataUri = null;
            if (! empty($setting->logo)) {
                $mime = 'image/png';
                if (class_exists(\finfo::class)) {
                    $finfo = new \finfo(FILEINFO_MIME_TYPE);
                    $detected = $finfo->buffer($setting->logo);
                    if (is_string($detected) && str_starts_with($detected, 'image/')) {
                        $mime = $detected;
                    }
                }
                $logoDataUri = 'data:' . $mime . ';base64,' . base64_encode($setting->logo);
            }

            return [
                'nama_instansi' => trim((string) ($setting->nama_instansi ?? '')),
                'alamat_lengkap' => implode(', ', $alamatParts),
                'kabupaten' => trim((string) ($setting->kabupaten ?? 'Banjarbaru')),
                'kontak' => trim((string) ($setting->kontak ?? '')),
                'email' => trim((string) ($setting->email ?? '')),
                'logo_data_uri' => $logoDataUri,
            ];
        };

        try {
            return Cache::remember('khanza_setting_kop', 3600, $resolver);
        } catch (\Throwable) {
            return $resolver();
        }
    }
}

<?php

namespace Tests\Feature;

use App\Services\ResepTteQrService;
use App\Support\KodeBerkas;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ResepTteQrTest extends TestCase
{
    public function test_tte_qr_disabled_returns_null_and_does_not_render_qr_img(): void
    {
        $noResep = $this->findSampleNoResep();
        if (! $noResep) {
            $this->markTestSkipped('Tidak ada sampel resep_obat di database khanza.');
        }

        config(['alarm.apotek_print.tte_qr_enabled' => false]);

        $this->getJson('/apotek/resep/' . rawurlencode($noResep) . '/data')
            ->assertStatus(200)
            ->assertJson(['tte_qr_data_uri' => null]);

        $this->get('/apotek/resep/' . rawurlencode($noResep) . '/print?autoprint=0')
            ->assertStatus(200)
            ->assertDontSee('id="tte-qr-img"', false);
    }

    public function test_tte_qr_enabled_persists_reusable_token_and_renders_in_data_print_and_pdf(): void
    {
        $sample = DB::connection('khanza')
            ->table('resep_obat as ro')
            ->join('reg_periksa as rp', 'rp.no_rawat', '=', 'ro.no_rawat')
            ->join('pasien as p', 'p.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->whereNotNull('ro.kd_dokter')
            ->where('ro.kd_dokter', '!=', '')
            ->where('ro.kd_dokter', '!=', '-')
            ->orderByDesc('ro.tgl_peresepan')
            ->first(['ro.no_resep', 'ro.no_rawat']);

        if (! $sample) {
            $this->markTestSkipped('Tidak ada sampel resep_obat dengan kd_dokter di database khanza.');
        }

        config([
            'alarm.apotek_print.tte_qr_enabled' => true,
            'alarm.apotek_print.tte_qr_base_url' => 'https://tte.rsunirwana.id/v/',
        ]);

        $existingTokens = DB::connection('khanza')
            ->table('rme_dokumen')
            ->where('jenis', ResepTteQrService::JENIS_RESEP)
            ->where('no_rawat', $sample->no_rawat)
            ->pluck('token')
            ->all();

        try {
            $res1 = $this->getJson('/apotek/resep/' . rawurlencode($sample->no_resep) . '/data');
            $res1->assertStatus(200);
            $qr1 = $res1->json('tte_qr_data_uri');
            $this->assertIsString($qr1);
            $this->assertStringStartsWith('data:image/png;base64,', $qr1);

            $tokensAfterFirst = DB::connection('khanza')
                ->table('rme_dokumen')
                ->where('jenis', ResepTteQrService::JENIS_RESEP)
                ->where('no_rawat', $sample->no_rawat)
                ->pluck('token')
                ->all();

            $this->assertNotEmpty($tokensAfterFirst);
            foreach ($tokensAfterFirst as $tok) {
                $this->assertNotNull(KodeBerkas::normalkan((string) $tok));
            }

            // Panggilan kedua untuk resep sama wajib pakai ulang token yang sama (idempotent)
            $res2 = $this->getJson('/apotek/resep/' . rawurlencode($sample->no_resep) . '/data');
            $res2->assertStatus(200);
            $this->assertSame($qr1, $res2->json('tte_qr_data_uri'));

            $tokensAfterSecond = DB::connection('khanza')
                ->table('rme_dokumen')
                ->where('jenis', ResepTteQrService::JENIS_RESEP)
                ->where('no_rawat', $sample->no_rawat)
                ->pluck('token')
                ->all();
            $this->assertCount(count($tokensAfterFirst), $tokensAfterSecond);

            // Print HTML memuat QR tanpa teks tambahan "Dokumen terdaftar di RME"
            $this->get('/apotek/resep/' . rawurlencode($sample->no_resep) . '/print?autoprint=0')
                ->assertStatus(200)
                ->assertSee('id="tte-qr-img"', false)
                ->assertDontSee('Dokumen terdaftar di RME');

            // PDF tetap valid dengan QR tersemat
            $pdfRes = $this->get('/apotek/resep/' . rawurlencode($sample->no_resep) . '/pdf');
            $pdfRes->assertStatus(200)
                ->assertHeader('Content-Type', 'application/pdf');
            $this->assertStringStartsWith('%PDF-', (string) $pdfRes->getContent());
        } finally {
            $newTokens = array_diff(
                DB::connection('khanza')
                    ->table('rme_dokumen')
                    ->where('jenis', ResepTteQrService::JENIS_RESEP)
                    ->where('no_rawat', $sample->no_rawat)
                    ->pluck('token')
                    ->all(),
                $existingTokens
            );

            if (! empty($newTokens)) {
                DB::connection('khanza')
                    ->table('rme_dokumen')
                    ->whereIn('token', $newTokens)
                    ->delete();
            }
        }
    }

    public function test_sidik_differs_for_different_no_resep_on_same_no_rawat(): void
    {
        $service = app(ResepTteQrService::class);
        $items = collect([(object) ['kode_brng' => 'B001', 'jml' => 10]]);
        $racikan = collect();

        $r1 = (object) ['no_resep' => '202612190001', 'kd_dokter' => 'D001', 'tgl_peresepan' => '2026-12-19', 'jam_peresepan' => '09:00:00'];
        $r2 = (object) ['no_resep' => '202612190002', 'kd_dokter' => 'D001', 'tgl_peresepan' => '2026-12-19', 'jam_peresepan' => '09:00:00'];

        $this->assertNotSame(
            $service->hitungSidik($r1, $items, $racikan),
            $service->hitungSidik($r2, $items, $racikan)
        );
    }

    private function findSampleNoResep(): ?string
    {
        return DB::connection('khanza')
            ->table('resep_obat as ro')
            ->join('reg_periksa as rp', 'rp.no_rawat', '=', 'ro.no_rawat')
            ->join('pasien as p', 'p.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->orderByDesc('ro.tgl_peresepan')
            ->value('ro.no_resep');
    }
}

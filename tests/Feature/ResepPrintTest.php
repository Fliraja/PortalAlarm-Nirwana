<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ResepPrintTest extends TestCase
{
    public function test_print_nonexistent_resep_returns_404(): void
    {
        $response = $this->get('/apotek/resep/TIDAK_ADA_RESEP_99999/print?autoprint=0');
        $response->assertStatus(404);
    }

    public function test_print_existing_resep_renders_required_fields_and_hides_excluded_fields(): void
    {
        $sample = DB::connection('khanza')
            ->table('resep_obat as ro')
            ->join('reg_periksa as rp', 'rp.no_rawat', '=', 'ro.no_rawat')
            ->join('pasien as p', 'p.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->join('resep_dokter as rd', 'rd.no_resep', '=', 'ro.no_resep')
            ->join('databarang as db', 'db.kode_brng', '=', 'rd.kode_brng')
            ->leftJoin('dokter as d', 'd.kd_dokter', '=', 'ro.kd_dokter')
            ->select([
                'ro.no_resep',
                'ro.no_rawat',
                'p.nm_pasien',
                'rp.no_rkm_medis',
                'd.nm_dokter',
                'db.nama_brng',
            ])
            ->orderByDesc('ro.tgl_peresepan')
            ->first();

        if (! $sample) {
            $this->markTestSkipped('Tidak ada sampel resep_obat + resep_dokter di database khanza.');
        }

        $response = $this->get('/apotek/resep/' . rawurlencode($sample->no_resep) . '/print?autoprint=0');

        $response->assertStatus(200)
            ->assertSee($sample->nm_pasien)
            ->assertSee($sample->no_rkm_medis)
            ->assertSee($sample->nama_brng)
            ->assertSee('<td class="col-no">R/</td>', false)
            ->assertSee('tte-qr-slot')
            ->assertDontSee('No. Rawat')
            ->assertDontSee('No. Resep')
            ->assertDontSee('TOTAL :')
            ->assertDontSee('Rp ')
            ->assertDontSee('PETUGAS');

        $this->getJson('/apotek/resep/' . rawurlencode($sample->no_resep) . '/data')
            ->assertStatus(200)
            ->assertJsonStructure([
                'items' => [
                    ['nama_brng', 'jml_formatted', 'kode_sat', 'aturan_pakai'],
                ],
            ]);

        if (! empty($sample->nm_dokter)) {
            $response->assertSee($sample->nm_dokter);
        }
    }

    public function test_apotek_page_includes_print_iframe_and_reprint_column(): void
    {
        $response = $this->get('/apotek');

        $response->assertStatus(200)
            ->assertSee('<iframe id="resep-print-frame"', false)
            ->assertSee('PRINT_RESEP_BASE_URL', false)
            ->assertSee('<th>Aksi</th>', false);
    }

    public function test_lab_and_radiologi_pages_do_not_include_resep_print_iframe(): void
    {
        $this->get('/lab')
            ->assertStatus(200)
            ->assertDontSee('<iframe id="resep-print-frame"', false)
            ->assertDontSee('<th>Aksi</th>', false);

        $this->get('/radiologi')
            ->assertStatus(200)
            ->assertDontSee('<iframe id="resep-print-frame"', false)
            ->assertDontSee('<th>Aksi</th>', false);
    }

    public function test_pdf_nonexistent_resep_returns_404(): void
    {
        $this->get('/apotek/resep/TIDAK_ADA_RESEP_99999/pdf')
            ->assertStatus(404);
    }

    public function test_pdf_existing_resep_returns_valid_pdf_download(): void
    {
        $noResep = DB::connection('khanza')
            ->table('resep_obat as ro')
            ->join('reg_periksa as rp', 'rp.no_rawat', '=', 'ro.no_rawat')
            ->join('pasien as p', 'p.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->orderByDesc('ro.tgl_peresepan')
            ->value('ro.no_resep');

        if (! $noResep) {
            $this->markTestSkipped('Tidak ada sampel resep_obat di database khanza.');
        }

        $response = $this->get('/apotek/resep/' . rawurlencode($noResep) . '/pdf');
        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringContainsString('attachment; filename="Resep_', (string) $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', (string) $response->getContent());

        $inlineResponse = $this->get('/apotek/resep/' . rawurlencode($noResep) . '/pdf?inline=1');
        $inlineResponse->assertStatus(200);
        $this->assertStringContainsString('inline; filename="Resep_', (string) $inlineResponse->headers->get('Content-Disposition'));
    }
}

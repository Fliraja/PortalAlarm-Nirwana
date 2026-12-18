<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QzTrayTest extends TestCase
{
    public function test_certificate_returns_404_when_missing(): void
    {
        config(['alarm.apotek_print.certificate_path' => storage_path('app/qz/tidak-ada-cert.txt')]);

        $response = $this->get('/api/qz/certificate');
        $response->assertStatus(404);
    }

    public function test_certificate_and_sign_work_with_generated_keys(): void
    {
        $this->artisan('qz:generate-keys')->assertExitCode(0);

        $certResponse = $this->get('/api/qz/certificate');
        $certResponse->assertStatus(200);
        $certPem = $certResponse->getContent();
        $this->assertStringContainsString('BEGIN CERTIFICATE', $certPem);

        $payload = 'portalalarm-qz-test-payload-' . time();
        $signResponse = $this->postJson('/api/qz/sign', ['request' => $payload]);
        $signResponse->assertStatus(200);

        $signatureRaw = base64_decode($signResponse->getContent(), true);
        $this->assertNotFalse($signatureRaw);

        $publicKey = openssl_pkey_get_public($certPem);
        $this->assertNotFalse($publicKey);
        $this->assertSame(1, openssl_verify($payload, $signatureRaw, $publicKey, OPENSSL_ALGO_SHA512));
    }

    public function test_sign_returns_422_when_payload_empty(): void
    {
        $response = $this->postJson('/api/qz/sign', ['request' => '']);
        $response->assertStatus(422);
    }

    public function test_apotek_page_includes_qz_tray_and_other_units_do_not(): void
    {
        $this->get('/apotek')
            ->assertStatus(200)
            ->assertSee('js/qz-tray.js', false)
            ->assertSee('id="printer-status-pill"', false)
            ->assertSee('QZ_PRINTER_NAME', false);

        $this->get('/lab')
            ->assertStatus(200)
            ->assertDontSee('js/qz-tray.js', false)
            ->assertDontSee('id="printer-status-pill"', false);

        $this->get('/radiologi')
            ->assertStatus(200)
            ->assertDontSee('js/qz-tray.js', false)
            ->assertDontSee('id="printer-status-pill"', false);
    }

    public function test_print_resep_in_qz_mode_hides_preview_toolbar_and_autoprint_script(): void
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

        $this->get('/apotek/resep/' . rawurlencode($noResep) . '/print?autoprint=0&mode=qz')
            ->assertStatus(200)
            ->assertDontSee('Pratinjau Struk 80mm')
            ->assertDontSee('window.print()');
    }

    public function test_resep_data_endpoint_returns_json_without_excluded_fields(): void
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

        $response = $this->getJson('/apotek/resep/' . rawurlencode($noResep) . '/data');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'kop' => ['nama_instansi', 'alamat_lengkap', 'kabupaten', 'kontak', 'email', 'logo_data_uri'],
                'resep' => ['nm_pasien', 'no_rkm_medis', 'penanggung', 'pemberi_resep', 'kd_dokter'],
                'items',
                'tanggal_resep',
            ])
            ->assertJsonMissingPath('resep.no_rawat')
            ->assertJsonMissingPath('resep.no_resep');
    }
}

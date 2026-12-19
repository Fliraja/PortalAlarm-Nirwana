<?php

namespace Tests\Feature;

use Tests\TestCase;

class AlarmPageTest extends TestCase
{
    public function test_home_page_returns_ok(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertSee('Portal Notifikasi Alarm')
            ->assertSee('Laboratorium')
            ->assertSee('Radiologi')
            ->assertSee('Farmasi / Apotek');
    }

    public function test_lab_page_returns_ok(): void
    {
        $response = $this->get('/lab');
        $response->assertStatus(200)
            ->assertSee('Lab')
            ->assertSee('Monitoring')
            ->assertSee('<th>Nama Pasien</th>', false)
            ->assertSee('<th>Dokter</th>', false)
            ->assertSee('<th>Jenis Rawat</th>', false)
            ->assertDontSee('<th>No. Rawat</th>', false);
    }

    public function test_radiologi_page_returns_ok(): void
    {
        $response = $this->get('/radiologi');
        $response->assertStatus(200)
            ->assertSee('Radiologi')
            ->assertSee('<th>Nama Pasien</th>', false)
            ->assertSee('<th>Dokter</th>', false)
            ->assertSee('<th>Jenis Rawat</th>', false)
            ->assertDontSee('<th>No. Rawat</th>', false);
    }

    public function test_apotek_page_returns_ok(): void
    {
        $response = $this->get('/apotek');
        $response->assertStatus(200)
            ->assertSee('Apotek')
            ->assertSee('<th>Nama Pasien</th>', false)
            ->assertSee('<th>Dokter</th>', false)
            ->assertSee('<th>Jenis Rawat</th>', false)
            ->assertDontSee('<th>No. Rawat</th>', false)
            ->assertSee('id="history-date-input"', false)
            ->assertSee('id="history-search-input"', false);
    }

    public function test_unit_page_supports_historical_date_query_param(): void
    {
        $response = $this->get('/apotek?date=2026-12-14');
        $response->assertStatus(200)
            ->assertSee('Riwayat Permintaan Tanggal 14/12/2026')
            ->assertSee('value="2026-12-14"', false);
    }

    public function test_invalid_unit_returns_404(): void
    {
        $response = $this->get('/non-existent-unit');
        $response->assertStatus(404);
    }
}

<?php

namespace Tests\Feature;

use App\Models\AlarmLog;
use App\Support\RacikanFormat;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ResepRacikanTest extends TestCase
{
    public function test_racikan_format_satuan_judul_dan_takaran(): void
    {
        $this->assertSame('bungkus', RacikanFormat::satuan('Puyer'));
        $this->assertSame('kapsul', RacikanFormat::satuan('Kapsul'));
        $this->assertSame('botol', RacikanFormat::satuan('Sirup'));
        $this->assertSame('pot', RacikanFormat::satuan('Salep'));
        $this->assertSame('racikan', RacikanFormat::satuan('Lainnya'));

        $this->assertSame('Kapsul', RacikanFormat::judul('Kapsul', 'Kapsul'));
        $this->assertSame('Puyer Nafsu Makan (Puyer)', RacikanFormat::judul('Puyer Nafsu Makan', 'Puyer'));
        $this->assertSame('1/2 tab', RacikanFormat::takaranBahan(1, 2, '', 'tab'));
        $this->assertSame('125 mg, 1/2 tab', RacikanFormat::takaranBahan(1, 2, '125', 'tab'));
        $this->assertSame('1 tab', RacikanFormat::takaranBahan(1, 1, null, 'tab'));
    }

    public function test_resep_racikan_renders_grouped_in_data_print_and_pdf(): void
    {
        $sample = DB::connection('khanza')
            ->table('resep_dokter_racikan as rdr')
            ->join('resep_obat as ro', 'ro.no_resep', '=', 'rdr.no_resep')
            ->join('reg_periksa as rp', 'rp.no_rawat', '=', 'ro.no_rawat')
            ->join('pasien as p', 'p.no_rkm_medis', '=', 'rp.no_rkm_medis')
            ->orderByDesc('ro.tgl_peresepan')
            ->first(['ro.no_resep', 'rdr.nama_racik']);

        if (! $sample) {
            $this->markTestSkipped('Tidak ada sampel resep_dokter_racikan di database khanza.');
        }

        $dataRes = $this->getJson('/apotek/resep/' . rawurlencode($sample->no_resep) . '/data');
        $dataRes->assertStatus(200)
            ->assertJsonStructure([
                'items',
                'racikan' => [
                    ['no_racik', 'judul', 'jml_dr_formatted', 'satuan_racik', 'aturan_pakai', 'keterangan', 'detail'],
                ],
            ]);

        $this->assertNotEmpty($dataRes->json('racikan'));

        $this->get('/apotek/resep/' . rawurlencode($sample->no_resep) . '/print?autoprint=0')
            ->assertStatus(200)
            ->assertSee($dataRes->json('racikan.0.judul'))
            ->assertSee($dataRes->json('racikan.0.satuan_racik'));

        $pdfRes = $this->get('/apotek/resep/' . rawurlencode($sample->no_resep) . '/pdf');
        $pdfRes->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', (string) $pdfRes->getContent());
    }

    public function test_apotek_history_includes_is_racikan_boolean(): void
    {
        $racikanDate = DB::connection('khanza')
            ->table('resep_dokter_racikan as rdr')
            ->join('resep_obat as ro', 'ro.no_resep', '=', 'rdr.no_resep')
            ->orderByDesc('ro.tgl_peresepan')
            ->value('ro.tgl_peresepan');

        if (! $racikanDate) {
            $this->markTestSkipped('Tidak ada tanggal resep racikan di database khanza.');
        }

        $res = $this->getJson('/api/alarm/apotek/history?date=' . $racikanDate);
        $res->assertStatus(200);

        $history = $res->json('history');
        $this->assertNotEmpty($history);
        $this->assertArrayHasKey('is_racikan', $history[0]);
        $this->assertTrue(collect($history)->contains(fn ($row) => $row['is_racikan'] === true));
    }

    public function test_apotek_re_alerts_when_items_increase_after_ack(): void
    {
        $todayResep = DB::connection('khanza')
            ->table('resep_obat')
            ->where('tgl_peresepan', now()->toDateString())
            ->orderByDesc('jam_peresepan')
            ->first(['no_resep', 'no_rawat']);

        if (! $todayResep) {
            $this->markTestSkipped('Tidak ada resep_obat hari ini untuk simulasi auto re-alert.');
        }

        $actualCount = AlarmLog::countResepItems($todayResep->no_resep);
        if ($actualCount < 2) {
            $this->markTestSkipped('Resep hari ini kurang dari 2 item untuk simulasi penambahan item.');
        }

        $existing = AlarmLog::where('jenis', 'apotek')
            ->where('kode_permintaan', $todayResep->no_resep)
            ->first();

        $originalState = $existing ? $existing->only(['item_count', 'revisi_count', 'waktu_ack']) : null;

        try {
            $log = $existing ?? AlarmLog::create([
                'jenis' => 'apotek',
                'kode_permintaan' => $todayResep->no_resep,
                'no_rawat' => $todayResep->no_rawat,
                'waktu_terdeteksi' => now(),
            ]);

            // Simulasi: sudah pernah di-ack ketika item_count masih lebih kecil 1
            $log->update([
                'item_count' => $actualCount - 1,
                'revisi_count' => 0,
                'waktu_ack' => now(),
            ]);

            AlarmLog::detectUnrecorded('apotek');
            $log->refresh();

            $this->assertNull($log->waktu_ack);
            $this->assertSame($actualCount, $log->item_count);
            $this->assertSame(1, $log->revisi_count);
        } finally {
            if ($existing && $originalState) {
                $existing->update($originalState);
            } elseif (isset($log) && ! $existing) {
                $log->delete();
            }
        }
    }
}

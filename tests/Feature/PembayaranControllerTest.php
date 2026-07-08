<?php

namespace Tests\Feature;

use App\Models\JenisPembayaran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembayaranControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_unpaid_bills_for_selected_student(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'XII A', 'tingkat' => 12]);
        $siswa = Siswa::create([
            'nama' => 'Budi',
            'nis' => '1001',
            'kelas_id' => $kelas->id,
            'status' => 'aktif',
        ]);
        $tahunAjaran = TahunAjaran::create([
            'nama' => '2025/2026',
            'tanggal_mulai' => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'status' => 'aktif',
        ]);
        $jenisPembayaran = JenisPembayaran::create(['nama' => 'SPP', 'deskripsi' => 'SPP']);

        Tagihan::create([
            'siswa_id' => $siswa->id,
            'jenis_pembayaran_id' => $jenisPembayaran->id,
            'tahun_ajaran_id' => $tahunAjaran->id,
            'periode_bulan' => '2026-07',
            'nominal' => 100000,
            'jatuh_tempo' => '2026-07-10',
            'status' => 'belum_lunas',
        ]);

        $response = $this->getJson(route('pembayaran.tagihan-siswa', $siswa));

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.siswa_id', $siswa->id);
    }
}

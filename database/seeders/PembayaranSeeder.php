<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\MetodePembayaran;
use Carbon\Carbon;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil tagihan yang berstatus 'lunas' — anggap ini yang sudah dibayar
        $tagihanLunas = Tagihan::with('jenisPembayaran')
            ->where('status', 'lunas')
            ->get()
            ->groupBy('siswa_id'); // Kelompokkan per siswa

        $petugasIds = User::where('role', 'petugas')->pluck('id');
        $metodeIds  = MetodePembayaran::pluck('id');

        if ($petugasIds->isEmpty() || $metodeIds->isEmpty()) {
            $this->command->warn('Skip PembayaranSeeder: butuh user petugas & metode pembayaran.');
            return;
        }

        $count = 0;

        foreach ($tagihanLunas as $siswaId => $tagihanList) {
            // Untuk setiap siswa, buat beberapa pembayaran acak (1-3 transaksi)
            $chunks = $tagihanList->chunk(rand(1, 2));

            foreach ($chunks as $group) {
                // Sebar tanggal pembayaran ke 6 bulan terakhir (agar grafik tren terisi)
                $tanggal = Carbon::now()->subDays(rand(0, 180));
                $total   = $group->sum('nominal');

                $pembayaran = Pembayaran::create([
                    'siswa_id'             => $siswaId,
                    'user_id'              => $petugasIds->random(),
                    'metode_pembayaran_id' => $metodeIds->random(),
                    'no_kwitansi'          => 'KW-' . $tanggal->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'tanggal_bayar'        => $tanggal,
                    'total_bayar'          => $total,
                    'bukti_bayar'          => null,
                    'qr_code'              => null,
                    'status'               => 'terverifikasi',
                ]);

                // Attach pivot detail_pembayaran (M:N)
                foreach ($group as $t) {
                    $pembayaran->jenisPembayaran()->attach($t->jenis_pembayaran_id, [
                        'jumlah' => $t->nominal,
                    ]);
                }

                $count++;
            }
        }

        $this->command->info("PembayaranSeeder: {$count} transaksi dibuat.");
    }
}

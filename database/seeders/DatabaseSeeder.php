<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\JenisPembayaran;
use App\Models\MetodePembayaran;
use App\Models\Siswa;
use App\Models\Tagihan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ── 1. USER (Admin & Petugas) ────────────────── */
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@berdikari.sch.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'no_telp'  => '6281234567890',
        ]);

        User::create([
            'name'     => 'Petugas Keuangan',
            'email'    => 'petugas@berdikari.sch.id',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
            'no_telp'  => '6281298765432',
        ]);

        /* ── 2. TAHUN AJARAN ──────────────────────────── */
        TahunAjaran::create([
            'nama'            => '2025/2026',
            'tanggal_mulai'   => '2025-07-01',
            'tanggal_selesai' => '2026-06-30',
            'status_aktif'    => true,
        ]);
        TahunAjaran::create([
            'nama'            => '2024/2025',
            'tanggal_mulai'   => '2024-07-01',
            'tanggal_selesai' => '2025-06-30',
            'status_aktif'    => false,
        ]);

        /* ── 3. KELAS ─────────────────────────────────── */
        $kelasData = [
            ['nama_kelas' => 'X-A',  'tingkat' => 10, 'wali_kelas' => 'Budi Santoso'],
            ['nama_kelas' => 'X-B',  'tingkat' => 10, 'wali_kelas' => 'Diana Rama'],
            ['nama_kelas' => 'XI-A', 'tingkat' => 11, 'wali_kelas' => 'Siti Aminah'],
            ['nama_kelas' => 'XII-A','tingkat' => 12, 'wali_kelas' => 'Ahmad Fauzi'],
        ];
        foreach ($kelasData as $k) Kelas::create($k);

        /* ── 4. JENIS PEMBAYARAN ──────────────────────── */
$jenis = [
    [
        'nama' => 'SPP Bulanan', 
        'nominal_default' => 250000, 
        'tipe' => 'wajib', // Sesuai ENUM: wajib
        'keterangan' => 'Iuran wajib bulanan'
    ],
    [
        'nama' => 'Uang Gedung', 
        'nominal_default' => 5000000, 
        'tipe' => 'wajib', // Sesuai ENUM: wajib
        'keterangan' => 'Pembangunan gedung'
    ],
    [
        'nama' => 'Uang Seragam', 
        'nominal_default' => 750000, 
        'tipe' => 'opsional', // Sesuai ENUM: opsional
        'keterangan' => 'Pembelian seragam sekolah'
    ],
    [
        'nama' => 'Ekstrakurikuler', 
        'nominal_default' => 100000, 
        'tipe' => 'opsional', // Sesuai ENUM: opsional
        'keterangan' => 'Biaya kegiatan tambahan'
    ],
];

foreach ($jenis as $j) {
    \App\Models\JenisPembayaran::create($j);
}

        /* ── 5. METODE PEMBAYARAN ─────────────────────── */
$metode = [
    ['nama' => 'Tunai',            'kategori' => 'Cash',    'keterangan' => 'Pembayaran langsung di kasir'],
    ['nama' => 'Transfer BCA',     'kategori' => 'Bank',    'keterangan' => 'Rek. 1234567890 a.n. Berdikari'],
    ['nama' => 'Transfer Mandiri', 'kategori' => 'Bank',    'keterangan' => 'Rek. 9876543210 a.n. Berdikari'],
    ['nama' => 'QRIS',             'kategori' => 'Digital', 'keterangan' => 'Scan QR di kasir'],
    ['nama' => 'GoPay',            'kategori' => 'Digital', 'keterangan' => 'E-wallet'],
];
foreach ($metode as $m) \App\Models\MetodePembayaran::create($m);


        /* ── 6. SISWA (pakai Factory) ─────────────────── */
        Siswa::factory(50)->create();

        /* ── 7. TAGIHAN (pakai Factory) ───────────────── */
        Tagihan::factory(120)->create();

        /* ── 8. PEMBAYARAN (dengan pivot detail_pembayaran) ── */
$this->call(PembayaranSeeder::class);

    }
}

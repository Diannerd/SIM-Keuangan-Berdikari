<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel transaksi: pembayaran (header / kwitansi).
     * Relasi: siswa (1:N), users/petugas (1:N), metode_pembayaran (1:N)
     * qr_code: nilai tambah untuk verifikasi keaslian kwitansi.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // petugas yang input
            $table->foreignId('metode_pembayaran_id')->constrained('metode_pembayaran')->onDelete('cascade');
            $table->string('no_kwitansi')->unique();
            $table->date('tanggal_bayar');
            $table->decimal('total_bayar', 12, 2);
            $table->string('bukti_bayar')->nullable();
            $table->string('qr_code')->nullable();
            $table->enum('status', ['pending', 'terverifikasi', 'dibatalkan'])->default('terverifikasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};

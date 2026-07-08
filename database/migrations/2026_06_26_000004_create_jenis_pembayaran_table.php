<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel master: jenis pembayaran (SPP, uang gedung, seragam, dll).
     */
    public function up(): void
    {
        Schema::create('jenis_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // contoh: SPP, Uang Gedung, Seragam
            $table->decimal('nominal_default', 12, 2)->default(0);
            $table->enum('tipe', ['wajib', 'opsional'])->default('wajib');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_pembayaran');
    }
};

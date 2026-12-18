<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // contoh: UJI-017
            $table->string('nama_pemohon');
            $table->string('instansi')->nullable();
            $table->string('jenis_uji'); // kalibrasi atau pengujian
            $table->string('status')->default('diterima'); // diterima, dalam_pengujian, selesai_uji, dibatalkan
            $table->dateTime('tanggal_masuk');
            $table->dateTime('tanggal_selesai')->nullable();
        });

        Schema::create('sampel', function (Blueprint $table) {
            $table->id();
            // Sengaja tanpa index: dibahas di latihan database.
            $table->unsignedBigInteger('permohonan_id');
            $table->foreign('permohonan_id')->references('id')->on('permohonan')->cascadeOnDelete();
            $table->string('jenis_alat'); // contoh: termometer_gelas
            $table->string('rentang')->nullable(); // contoh: 0-100 C
            $table->unsignedInteger('jumlah');
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('permohonan_id');
            $table->foreign('permohonan_id')->references('id')->on('permohonan')->cascadeOnDelete();
            $table->unsignedInteger('jumlah'); // rupiah
            $table->dateTime('dibayar_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('sampel');
        Schema::dropIfExists('permohonan');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Halaman daftar memfilter status lalu mengurutkan tanggal_masuk: satu index komposit menghapus scan dan sort.
        Schema::table('permohonan', function (Blueprint $table) {
            $table->index(['status', 'tanggal_masuk'], 'idx_permohonan_status_tanggal');
        });
        // Relasi sampel dicari per permohonan_id: tanpa index ini, tabel sampel di-scan untuk setiap permohonan.
        Schema::table('sampel', function (Blueprint $table) {
            $table->index('permohonan_id', 'idx_sampel_permohonan');
        });
    }

    public function down(): void
    {
        Schema::table('sampel', function (Blueprint $table) {
            $table->dropIndex('idx_sampel_permohonan');
        });
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropIndex('idx_permohonan_status_tanggal');
        });
    }
};

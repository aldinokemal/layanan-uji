<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

// Jalankan satu perintah SQL ke database lokal, karena sqlite3 CLI belum tentu terpasang.
// Contoh: php artisan sql "EXPLAIN QUERY PLAN SELECT * FROM permohonan WHERE status = 'selesai_uji'"
Artisan::command('sql {perintah}', function (string $perintah) {
    $mulai = microtime(true);
    $hasil = array_map(fn ($baris) => (array) $baris, DB::select($perintah));
    if ($hasil) {
        $this->table(array_keys($hasil[0]), $hasil);
    } else {
        $this->info('(tidak ada baris)');
    }
    $this->line(sprintf('%.1f ms', (microtime(true) - $mulai) * 1000));
})->purpose('Jalankan SQL ke database lokal');

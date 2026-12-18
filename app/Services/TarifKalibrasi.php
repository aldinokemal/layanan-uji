<?php

namespace App\Services;

use RuntimeException;

// Tarif kalibrasi. Spesifikasi: docs/spec/tarif.md
// Sengaja belum diimplementasikan: dipakai di demo TDD (Blok 2).
class TarifKalibrasi
{
    public function hitungTarif(string $jenisAlat, int $jumlah): int
    {
        throw new RuntimeException('hitungTarif belum diimplementasikan');
    }
}

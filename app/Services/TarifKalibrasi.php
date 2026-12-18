<?php

namespace App\Services;

use InvalidArgumentException;

// Tarif kalibrasi. Spesifikasi: docs/spec/tarif.md
class TarifKalibrasi
{
    private const TARIF_PER_ALAT = [
        'termometer_gelas' => 250000,
        'termometer_digital' => 300000,
        'timbangan_analitik' => 400000,
        'jangka_sorong' => 150000,
    ];

    public function hitungTarif(string $jenisAlat, int $jumlah): int
    {
        if (! isset(self::TARIF_PER_ALAT[$jenisAlat])) {
            throw new InvalidArgumentException("Jenis alat tidak dikenal: $jenisAlat");
        }
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah alat minimal 1');
        }

        return self::TARIF_PER_ALAT[$jenisAlat] * $jumlah;
    }
}

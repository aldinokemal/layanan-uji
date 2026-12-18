<?php

namespace Tests\Unit;

use App\Services\TarifKalibrasi;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

// Acceptance criteria dari docs/spec/tarif.md
class TarifKalibrasiTest extends TestCase
{
    public function test_dua_termometer_gelas_bertarif_500_ribu(): void
    {
        $this->assertSame(500000, (new TarifKalibrasi)->hitungTarif('termometer_gelas', 2));
    }

    public function test_jumlah_alat_nol_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('minimal 1');
        (new TarifKalibrasi)->hitungTarif('termometer_gelas', 0);
    }

    public function test_jenis_alat_tidak_dikenal_ditolak_bukan_nol(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('barometer');
        (new TarifKalibrasi)->hitungTarif('barometer', 1);
    }
}

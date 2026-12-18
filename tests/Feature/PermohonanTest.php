<?php

namespace Tests\Feature;

use App\Repositories\PermohonanRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class PermohonanTest extends TestCase
{
    use RefreshDatabase;

    private const CONTOH = [
        'nama_pemohon' => 'Siti Aminah',
        'instansi' => 'PT Kulit Jaya',
        'jenis_uji' => 'kalibrasi',
        'jenis_alat' => 'termometer_gelas',
        'rentang' => '0-100 C',
        'jumlah_sampel' => 2,
    ];

    private function repo(): PermohonanRepository
    {
        return app(PermohonanRepository::class);
    }

    public function test_permohonan_baru_mendapat_kode_uji_berurutan(): void
    {
        $this->assertSame('UJI-001', $this->repo()->buat(self::CONTOH)->kode);
        $this->assertSame('UJI-002', $this->repo()->buat(self::CONTOH)->kode);
    }

    public function test_permohonan_baru_berstatus_diterima_dan_menyimpan_sampel(): void
    {
        $kode = $this->repo()->buat(self::CONTOH)->kode;
        $p = $this->repo()->ambil($kode);

        $this->assertSame('diterima', $p->status);
        $this->assertSame('termometer_gelas', $p->sampel[0]->jenis_alat);
        $this->assertSame(2, (int) $p->sampel[0]->jumlah);
    }

    public function test_ubah_status_menolak_status_yang_tidak_dikenal(): void
    {
        $kode = $this->repo()->buat(self::CONTOH)->kode;

        $this->expectException(InvalidArgumentException::class);
        $this->repo()->ubahStatus($kode, 'hilang');
    }

    public function test_daftar_memfilter_status(): void
    {
        $this->repo()->buat(self::CONTOH);
        $kode = $this->repo()->buat(self::CONTOH)->kode;
        $this->repo()->ubahStatus($kode, 'dalam_pengujian');

        $hasil = $this->repo()->daftar('dalam_pengujian');

        $this->assertSame(1, $hasil->total());
        $this->assertSame($kode, $hasil->items()[0]->kode);
    }

    public function test_status_baru_langsung_terlihat_setelah_ubah_status_bug_uji_017(): void
    {
        $kode = $this->repo()->buat(self::CONTOH)->kode;
        $this->repo()->ubahStatus($kode, 'dalam_pengujian');
        $this->assertSame('dalam_pengujian', $this->repo()->ambil($kode)->status); // detail dibuka, masuk cache

        $this->repo()->ubahStatus($kode, 'selesai_uji');

        $this->assertSame('selesai_uji', $this->repo()->ambil($kode)->status);
    }
}

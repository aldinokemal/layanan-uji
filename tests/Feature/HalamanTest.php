<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_permohonan_baru_tampil(): void
    {
        $this->get('/permohonan/baru')
            ->assertOk()
            ->assertSee('name="nama_pemohon"', false)
            ->assertSee('Kirim');
    }

    public function test_kirim_form_membuat_permohonan_dan_membuka_detailnya(): void
    {
        $this->post('/permohonan', [
            'nama_pemohon' => 'Budi Santoso',
            'jenis_uji' => 'kalibrasi',
            'jenis_alat' => 'termometer_gelas',
            'jumlah_sampel' => 2,
        ])->assertRedirect('/permohonan/UJI-001');

        $this->get('/permohonan/UJI-001')->assertOk()->assertSee('Budi Santoso');
    }

    public function test_daftar_permohonan_tampil(): void
    {
        $this->get('/permohonan')->assertOk()->assertSee('Daftar permohonan');
    }
}

<?php

namespace App\Repositories;

use App\Models\Permohonan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PermohonanRepository
{
    // Detail permohonan di-cache supaya halaman detail tidak query ulang setiap dibuka.
    private const CACHE_TTL_DETIK = 600;

    public function buat(array $data): Permohonan
    {
        return DB::transaction(function () use ($data) {
            $id = (int) Permohonan::max('id') + 1;
            $permohonan = Permohonan::create([
                'id' => $id,
                'kode' => sprintf('UJI-%03d', $id),
                'nama_pemohon' => $data['nama_pemohon'],
                'instansi' => $data['instansi'] ?? null,
                'jenis_uji' => $data['jenis_uji'],
                'tanggal_masuk' => now(),
            ]);
            $permohonan->sampel()->create([
                'jenis_alat' => $data['jenis_alat'],
                'rentang' => $data['rentang'] ?? null,
                'jumlah' => (int) $data['jumlah_sampel'],
            ]);

            return $permohonan;
        });
    }

    public function ambil(string $kode): ?Permohonan
    {
        return Cache::remember("permohonan.$kode", self::CACHE_TTL_DETIK, function () use ($kode) {
            return Permohonan::with('sampel')->where('kode', $kode)->first();
        });
    }

    public function ubahStatus(string $kode, string $statusBaru): bool
    {
        if (! array_key_exists($statusBaru, Permohonan::LABEL_STATUS)) {
            throw new InvalidArgumentException("Status tidak dikenal: $statusBaru");
        }

        $perubahan = ['status' => $statusBaru];
        if ($statusBaru === 'selesai_uji') {
            $perubahan['tanggal_selesai'] = now();
        }

        $berubah = Permohonan::where('kode', $kode)->update($perubahan) === 1;
        // Akar masalah UJI-017: cache detail tidak dibuang setelah status berubah.
        Cache::forget("permohonan.$kode");

        return $berubah;
    }

    // Dipakai halaman daftar permohonan.
    public function daftar(string $status = 'dalam_pengujian'): LengthAwarePaginator
    {
        return Permohonan::where('status', $status)
            ->orderByDesc('tanggal_masuk')
            ->paginate(50)
            ->withQueryString();
    }
}

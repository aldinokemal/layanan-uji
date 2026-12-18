<?php

namespace App\Services;

use App\Models\Permohonan;

class Kuitansi
{
    private const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    public function teks(string $kode): ?string
    {
        $permohonan = Permohonan::with('pembayaran')->where('kode', $kode)->first();
        if (! $permohonan || ! $permohonan->pembayaran) {
            return null;
        }

        $waktu = strtotime($permohonan->pembayaran->dibayar_pada);
        $tanggal = date('j', $waktu).' '.self::NAMA_BULAN[date('n', $waktu) - 1].' '.date('Y', $waktu);
        $jumlah = number_format($permohonan->pembayaran->jumlah, 0, ',', '.');

        return "Telah diterima dari {$permohonan->nama_pemohon} sebesar Rp{$jumlah} untuk {$permohonan->kode} pada {$tanggal}.";
    }
}

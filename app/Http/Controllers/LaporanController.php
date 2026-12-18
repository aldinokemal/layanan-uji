<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LaporanController extends Controller
{
    // Ekspor CSV permohonan selesai uji untuk laporan bulanan, ?bulan=YYYY-MM
    public function csv(Request $request): Response
    {
        $bulan = $request->query('bulan', now()->format('Y-m'));
        $baris = Permohonan::where('status', 'selesai_uji')
            ->where('tanggal_selesai', 'like', "$bulan%")
            ->orderBy('tanggal_selesai')
            ->get();

        $isi = ['kode,nama_pemohon,instansi,tanggal_masuk,tanggal_selesai'];
        foreach ($baris as $b) {
            // Format dd/mm/yyyy untuk Excel.
            $masuk = implode('/', array_reverse(explode('-', substr($b->tanggal_masuk, 0, 10))));
            $selesai = implode('/', array_reverse(explode('-', substr($b->tanggal_selesai, 0, 10))));
            $isi[] = implode(',', [$b->kode, $b->nama_pemohon, $b->instansi, $masuk, $selesai]);
        }

        return response(implode("\n", $isi), 200, ['Content-Type' => 'text/csv; charset=utf-8']);
    }
}

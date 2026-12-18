<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Repositories\PermohonanRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PermohonanController extends Controller
{
    public function __construct(private PermohonanRepository $repo) {}

    public function index(Request $request): View
    {
        $status = array_key_exists($request->query('status'), Permohonan::LABEL_STATUS)
            ? $request->query('status')
            : 'dalam_pengujian';

        return view('permohonan.index', [
            'daftar' => $this->repo->daftar($status),
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('permohonan.create', [
            'daftar_jenis_uji' => ['kalibrasi' => 'Kalibrasi', 'pengujian' => 'Pengujian'],
            'opsiAlat' => [
                'termometer_gelas' => 'Termometer gelas',
                'termometer_digital' => 'Termometer digital',
                'timbangan_analitik' => 'Timbangan analitik',
                'jangka_sorong' => 'Jangka sorong',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $permohonan = $this->repo->buat($request->only([
            'nama_pemohon', 'instansi', 'jenis_uji', 'jenis_alat', 'rentang', 'jumlah_sampel',
        ]));
        Log::info("POST /permohonan dibuat={$permohonan->kode}");

        return redirect()->route('permohonan.show', $permohonan->kode);
    }

    public function show(string $kode): View
    {
        $permohonan = $this->repo->ambil($kode);
        abort_if(! $permohonan, 404, "Permohonan $kode tidak ada.");
        Log::info("GET /permohonan/$kode status_tampil={$permohonan->status}");

        return view('permohonan.show', ['p' => $permohonan]);
    }

    public function ubahStatus(Request $request, string $kode): RedirectResponse
    {
        $status = (string) $request->input('status');
        $ok = $this->repo->ubahStatus($kode, $status);
        Log::info("POST /permohonan/$kode/status status=$status ".($ok ? 'ok' : 'tidak ditemukan'));

        return redirect()->route('permohonan.show', $kode);
    }
}

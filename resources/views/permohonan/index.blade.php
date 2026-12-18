<x-layout judul="Daftar permohonan">
    <nav class="tabs">
        @foreach (\App\Models\Permohonan::LABEL_STATUS as $kunci => $label)
            <a @class(['tab', 'tab--aktif' => $kunci === $status]) href="{{ route('permohonan.index', ['status' => $kunci]) }}">{{ $label }}</a>
        @endforeach
    </nav>
    <p class="ringkas">{{ number_format($daftar->total(), 0, ',', '.') }} permohonan · halaman {{ $daftar->currentPage() }} dari {{ $daftar->lastPage() }}</p>
    <table class="tabel">
        <thead>
            <tr><th>Kode</th><th>Pemohon</th><th>Instansi</th><th>Jenis</th><th>Sampel</th><th>Masuk</th></tr>
        </thead>
        <tbody>
            @foreach ($daftar as $p)
                <tr>
                    <td><a href="{{ route('permohonan.show', $p->kode) }}">{{ $p->kode }}</a></td>
                    <td>{{ $p->nama_pemohon }}</td>
                    <td>{{ $p->instansi }}</td>
                    <td>{{ $p->jenis_uji }}</td>
                    <td class="angka">{{ $p->sampel->sum('jumlah') }}</td>
                    <td>{{ date('j/n/Y', strtotime($p->tanggal_masuk)) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="paging">
        @if ($daftar->previousPageUrl())<a href="{{ $daftar->previousPageUrl() }}">&larr; Sebelumnya</a>@endif
        @if ($daftar->nextPageUrl())<a href="{{ $daftar->nextPageUrl() }}">Berikutnya &rarr;</a>@endif
    </p>
</x-layout>

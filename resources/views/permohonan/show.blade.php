<x-layout :judul="'Permohonan '.$p->kode">
    <dl class="detail">
        <dt>Status</dt>
        <dd><span class="status status--{{ $p->status }}">{{ $p->labelStatus() }}</span></dd>
        <dt>Pemohon</dt>
        <dd>{{ $p->nama_pemohon }}@if ($p->instansi), {{ $p->instansi }}@endif</dd>
        <dt>Jenis uji</dt>
        <dd>{{ $p->jenis_uji }}</dd>
        <dt>Masuk</dt>
        <dd>{{ \Carbon\Carbon::parse($p->tanggal_masuk)->format('d-m-Y H:i') }}</dd>
        <dt>Selesai</dt>
        <dd>{{ $p->tanggal_selesai ? \Carbon\Carbon::parse($p->tanggal_selesai)->format('d-m-Y') : '-' }}</dd>
        <dt>Sampel</dt>
        <dd>
            <ul>
                @foreach ($p->sampel as $s)
                    <li>{{ $s->jenis_alat }} @if ($s->rentang)({{ $s->rentang }})@endif &times; {{ $s->jumlah }}</li>
                @endforeach
            </ul>
        </dd>
    </dl>

    @php
        $aksi = ['diterima' => ['dalam_pengujian', 'Mulai pengujian'], 'dalam_pengujian' => ['selesai_uji', 'Selesai uji']][$p->status] ?? null;
    @endphp
    @if ($aksi)
        <form method="post" action="{{ route('permohonan.status', $p->kode) }}">
            @csrf
            <input type="hidden" name="status" value="{{ $aksi[0] }}">
            <x-form.tombol>{{ $aksi[1] }}</x-form.tombol>
        </form>
    @endif
</x-layout>

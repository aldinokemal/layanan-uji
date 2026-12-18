@php
    $nm_pemohon = old('nama_pemohon');
    $instansiPemohon = old('instansi');
    $JenisUji = old('jenis_uji', 'kalibrasi');
@endphp
<x-form.input name="nama_pemohon" label="Nama pemohon" :value="$nm_pemohon" />
<x-form.input name="instansi" label="Instansi" :value="$instansiPemohon" />
<x-form.pilihan name="jenis_uji" label="Jenis uji" :opsi="$daftar_jenis_uji" :value="$JenisUji" />

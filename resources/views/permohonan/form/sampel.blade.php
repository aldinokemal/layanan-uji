@php
    $ALAT = old('jenis_alat', 'termometer_gelas');
    $rentang_ukur = old('rentang');
    $jml_sampel = old('jumlah_sampel', 1);
@endphp
<x-form.pilihan name="jenis_alat" label="Jenis alat" :opsi="$opsiAlat" :value="$ALAT" />
<x-form.input name="rentang" label="Rentang ukur" :value="$rentang_ukur" />
<x-form.input name="jumlah_sampel" label="Jumlah sampel" type="number" :value="$jml_sampel" />

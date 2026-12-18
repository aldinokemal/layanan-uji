<x-layout judul="Permohonan uji baru">
    <form method="post" action="{{ route('permohonan.store') }}" class="form">
        @csrf
        @include('permohonan.form.identitas')
        @include('permohonan.form.sampel')
        <x-form.tombol>Kirim</x-form.tombol>
    </form>
</x-layout>

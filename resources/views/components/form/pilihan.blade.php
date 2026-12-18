{{-- Komponen form bersama. Pakai ini untuk semua form baru, jangan buat style sendiri. --}}
@props(['name', 'label', 'opsi' => [], 'value' => null])
<div @class(['field', 'field--error' => $errors->has($name)])>
    <label for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}">
        @foreach ($opsi as $nilai => $teks)
            <option value="{{ $nilai }}" @selected(old($name, $value) === $nilai)>{{ $teks }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="field__error">{{ $message }}</p>
    @enderror
</div>

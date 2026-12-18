{{-- Komponen form bersama. Pakai ini untuk semua form baru, jangan buat style sendiri. --}}
@props(['name', 'label', 'value' => null, 'type' => 'text'])
<div @class(['field', 'field--error' => $errors->has($name)])>
    <label for="{{ $name }}">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes }}>
    @error($name)
        <p class="field__error">{{ $message }}</p>
    @enderror
</div>

@props(['name', 'label'])

<div class="form-check mb-3">
    <input {{ $attributes->class('form-check-input')->merge(['id' => $name, 'name' => $name, 'type' => 'checkbox', 'value' => '1']) }} @checked(old($name))>
    <label class="form-check-label" for="{{ $name }}">{{ $label }}</label>
</div>

@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'bag' => 'default', 'help' => null])

@php
    $id = $attributes->get('id', $name);
    $error = $errors->getBag($bag)->first($name);
    $describedBy = collect(["{$id}-error" => $error, "{$id}-help" => $help])->filter()->keys()->implode(' ');
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label fw-medium">{{ $label ?? __("validation.attributes.{$name}") }}</label>
    <input
        {{ $attributes->class(['form-control', 'is-invalid' => $error])->merge([
            'id' => $id,
            'name' => $name,
            'type' => $type,
            'value' => $type === 'password' ? null : old($name, $value),
            'aria-invalid' => $error ? 'true' : null,
            'aria-describedby' => $describedBy ?: null,
        ]) }}
    >
    @if ($error)
        <div id="{{ $id }}-error" class="invalid-feedback">{{ $error }}</div>
    @endif
    @if ($help)
        <div id="{{ $id }}-help" class="form-text">{{ $help }}</div>
    @endif
</div>

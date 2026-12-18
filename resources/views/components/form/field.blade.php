{{-- input, textarea ve select bileşenlerinin ortak şablonu: etiket, hata, yardım metni ve erişilebilirlik öznitelikleri. --}}
@props([
    'control', 'name',
    'label' => null, 'type' => 'text', 'value' => null, 'bag' => 'default', 'help' => null,
    'options' => [], 'placeholder' => null,
])

@php
    $id = $attributes->get('id', $name);
    $error = $errors->getBag($bag)->first($name);
    $describedBy = collect(["{$id}-error" => $error, "{$id}-help" => $help])->filter()->keys()->implode(' ');
    $current = in_array($type, ['password', 'file'], true) ? null : old($name, $value);
    $controlAttributes = $attributes
        ->class([$control === 'select' ? 'form-select' : 'form-control', 'is-invalid' => $error])
        ->merge([
            'id' => $id,
            'name' => $name,
            'aria-invalid' => $error ? 'true' : null,
            'aria-describedby' => $describedBy ?: null,
        ]);
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label fw-medium">{{ $label ?? __("validation.attributes.{$name}") }}</label>

    @switch($control)
        @case('textarea')
            <textarea {{ $controlAttributes->merge(['rows' => 4]) }}>{{ $current }}</textarea>
            @break
        @case('select')
            <select {{ $controlAttributes }}>
                @if ($placeholder)
                    <option value="">{{ $placeholder }}</option>
                @endif
                @foreach ($options as $key => $text)
                    <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
                @endforeach
            </select>
            @break
        @default
            <input {{ $controlAttributes->merge(['type' => $type, 'value' => $current, 'placeholder' => $placeholder]) }}>
    @endswitch

    @if ($error)
        <div id="{{ $id }}-error" class="invalid-feedback">{{ $error }}</div>
    @endif
    @if ($help)
        <div id="{{ $id }}-help" class="form-text">{{ $help }}</div>
    @endif
</div>

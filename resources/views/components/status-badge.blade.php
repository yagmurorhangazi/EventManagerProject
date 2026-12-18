@props(['status'])

@php
    use App\Enums\EventStatus;

    $color = match ($status) {
        EventStatus::Published => 'success',
        EventStatus::Cancelled => 'danger',
        EventStatus::Draft => 'secondary',
    };
@endphp

<span {{ $attributes->class("badge text-bg-{$color}") }}>{{ $status->label() }}</span>

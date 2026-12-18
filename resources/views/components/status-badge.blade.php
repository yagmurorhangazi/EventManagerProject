@props(['status'])

@php
    use App\Enums\ApplicationStatus;
    use App\Enums\EventStatus;

    $color = match ($status) {
        EventStatus::Published, ApplicationStatus::Approved => 'success',
        EventStatus::Cancelled, ApplicationStatus::Rejected => 'danger',
        ApplicationStatus::Pending => 'warning',
        EventStatus::Draft => 'secondary',
    };
@endphp

<span {{ $attributes->class("badge text-bg-{$color}") }}>{{ $status->label() }}</span>

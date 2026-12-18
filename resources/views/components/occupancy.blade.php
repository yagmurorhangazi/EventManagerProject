@props(['event'])

@php($percentage = $event->occupancyPercentage())

<div {{ $attributes->class('occupancy') }}>
    <div class="d-flex justify-content-between gap-3 text-nowrap">
        <span>{{ $event->active_registrations_count }} / {{ $event->capacity }}</span>
        <span class="text-secondary">{{ __('events.occupancy_rate', ['percentage' => $percentage]) }}</span>
    </div>
    <div class="progress" role="progressbar" aria-label="{{ __('events.occupancy') }}" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: {{ $percentage }}%"></div>
    </div>
</div>

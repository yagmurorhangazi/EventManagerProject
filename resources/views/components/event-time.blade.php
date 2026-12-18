@props(['event'])

@php($sameDay = $event->starts_at->isSameDay($event->ends_at))

<time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->isoFormat('D MMMM YYYY dddd, HH:mm') }}</time>
–
<time datetime="{{ $event->ends_at->toIso8601String() }}">{{ $event->ends_at->isoFormat($sameDay ? 'HH:mm' : 'D MMMM YYYY dddd, HH:mm') }}</time>

{{-- Görsel yoksa kategorinin rengi ve simgesi kapak olur. --}}
<div {{ $attributes->class(['event-cover', "category-color--{$event->category->colorIndex()}"]) }}>
    @if ($imageUrl)
        <img src="{{ $imageUrl }}" alt="" loading="lazy">
    @else
        <i class="bi bi-{{ $event->category->icon() }} event-cover__icon" aria-hidden="true"></i>
    @endif
    <time class="event-cover__date" datetime="{{ $event->starts_at->toIso8601String() }}">
        <span class="event-cover__day">{{ $event->starts_at->isoFormat('D') }}</span>
        <span class="event-cover__month">{{ $event->starts_at->isoFormat('MMM') }}</span>
    </time>
</div>

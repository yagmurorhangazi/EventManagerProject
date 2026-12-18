{{-- Görsel yoksa kategoriye göre renklenen bir zemin üzerinde tarih öne çıkar. --}}
<div {{ $attributes->class(['event-cover', "event-cover--{$color}" => ! $imageUrl]) }}>
    @if ($imageUrl)
        <img src="{{ $imageUrl }}" alt="" loading="lazy">
    @endif
    <time class="event-cover__date" datetime="{{ $event->starts_at->toIso8601String() }}">
        <span class="event-cover__day">{{ $event->starts_at->isoFormat('D') }}</span>
        <span class="event-cover__month">{{ $event->starts_at->isoFormat('MMM') }}</span>
    </time>
</div>

@props(['event', 'label' => null])

<article class="card event-card h-100">
    <x-event-cover :event="$event" class="card-img-top" />
    <div class="card-body d-flex flex-column">
        <p class="text-secondary small fw-medium mb-1">{{ $label ?? $event->category->name }}</p>
        <h3 class="h5 mb-3">
            <a class="stretched-link text-body" href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
        </h3>
        <ul class="event-card__facts">
            <li><i class="bi bi-clock" aria-hidden="true"></i> {{ $event->starts_at->isoFormat('dddd HH:mm') }}</li>
            <li><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $event->venue }}</li>
        </ul>
        <p class="event-card__seats"><x-event-seats :event="$event" /></p>
    </div>
</article>

@props(['event'])

<article class="card event-card h-100">
    <x-event-cover :event="$event" class="card-img-top" />
    <div class="card-body d-flex flex-column">
        <p class="text-secondary small mb-1">{{ $event->category->name }}</p>
        <h3 class="h5 mb-2">
            <a class="stretched-link text-body" href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
        </h3>
        <p class="text-secondary mb-3">{{ $event->starts_at->isoFormat('dddd HH:mm') }} · {{ $event->venue }}</p>
        <p class="mt-auto mb-0 small fw-medium"><x-event-seats :event="$event" /></p>
    </div>
</article>

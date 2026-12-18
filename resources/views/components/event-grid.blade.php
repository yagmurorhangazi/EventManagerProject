@props(['events'])

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 event-grid">
    @foreach ($events as $event)
        <div class="col"><x-event-card :event="$event" /></div>
    @endforeach
</div>

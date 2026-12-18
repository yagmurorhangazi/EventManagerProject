@props(['events'])

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @foreach ($events as $event)
        <div class="col"><x-event-card :event="$event" /></div>
    @endforeach
</div>

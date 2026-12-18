@use('App\Enums\EventStatus')

<ul class="list-group">
    @foreach ($events as $event)
        <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-3 p-3">
            <div>
                <a class="fw-medium" href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                @if ($event->status === EventStatus::Cancelled)
                    <x-status-badge :status="$event->status" />
                @endif
                <div class="text-secondary small"><x-event-time :event="$event" /> · {{ $event->venue }}</div>
            </div>
            @if ($event->isOpenForRegistration())
                <x-cancel-registration :event="$event" class="btn-sm" />
            @endif
        </li>
    @endforeach
</ul>

@use('App\Enums\EventStatus')

<ul class="dashboard-event-list">
    @foreach ($events as $event)
        <li class="dashboard-event-item">
            <div class="event-date-tile" aria-hidden="true">
                <strong>{{ $event->starts_at->isoFormat('D') }}</strong>
                <span>{{ $event->starts_at->isoFormat('MMM') }}</span>
            </div>
            <div class="dashboard-event-copy">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                    @if ($event->status === EventStatus::Cancelled)
                        <x-status-badge :status="$event->status" />
                    @endif
                </div>
                <p>
                    <span><i class="bi bi-clock" aria-hidden="true"></i>{{ $event->starts_at->isoFormat('dddd, HH:mm') }}</span>
                    <span><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $event->venue }}</span>
                </p>
            </div>
            <div class="dashboard-event-action">
                @if ($event->isOpenForRegistration())
                    <x-cancel-registration :event="$event" class="btn-sm" />
                @else
                    <a class="btn btn-sm btn-light" href="{{ route('events.show', $event) }}" aria-label="{{ $event->title }}">
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </li>
    @endforeach
</ul>

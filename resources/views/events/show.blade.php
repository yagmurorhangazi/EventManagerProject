@use('App\Enums\EventStatus')

<x-layouts.app :title="$event->title">
    {{-- Bağlantı WhatsApp gibi uygulamalarda paylaşıldığında çıkan önizleme. --}}
    <x-slot:head>
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $event->title }}">
        <meta property="og:description" content="{{ Str::limit(Str::squish($event->description), 160) }}">
        <meta property="og:url" content="{{ route('events.show', $event) }}">
    </x-slot>

    <article class="container py-5">
        <x-flash />

        @if ($event->status === EventStatus::Draft)
            <x-alert type="warning">{{ __('events.draft_notice') }}</x-alert>
        @elseif ($event->status === EventStatus::Cancelled)
            <x-alert type="danger">{{ __('events.cancelled_notice') }}</x-alert>
        @endif

        <div class="row g-4 g-lg-5">
            <div class="col-lg-8">
                <x-event-cover :event="$event" class="event-cover--large mb-4" />
                <p class="text-secondary mb-1">{{ $event->category->name }}</p>
                <h1 class="mb-4">{{ $event->title }}</h1>
                <div class="preserve-lines event-description">{{ $event->description }}</div>
            </div>

            <aside class="col-lg-4">
                <x-card>
                    <dl class="mb-0">
                        <dt>{{ __('events.when') }}</dt>
                        <dd class="mb-3"><x-event-time :event="$event" /></dd>
                        <dt>{{ __('events.where') }}</dt>
                        <dd class="mb-3">{{ $event->venue }}<br><span class="text-secondary">{{ $event->address }}</span></dd>
                        <dt>{{ __('events.organizer') }}</dt>
                        <dd class="mb-3">{{ $event->organizer->name }}</dd>
                        <dt>{{ __('validation.attributes.capacity') }}</dt>
                        <dd class="mb-0">{{ __('events.capacity_summary', ['capacity' => $event->capacity]) }} <x-event-seats :event="$event" /></dd>
                    </dl>
                </x-card>

                @include('events._registration')

                @if ($event->status === EventStatus::Published)
                    <x-share-event :event="$event" class="mt-3" />
                @endif

                @can('viewAttendees', $event)
                    <a class="btn btn-outline-secondary w-100 mt-3" href="{{ route('manage.events.attendees.index', $event) }}">{{ __('attendees.title') }}</a>
                @endcan
                @can('update', $event)
                    <a class="btn btn-outline-secondary w-100 mt-3" href="{{ route('manage.events.edit', $event) }}">{{ __('events.edit') }}</a>
                @endcan
            </aside>
        </div>
    </article>
</x-layouts.app>

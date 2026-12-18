<x-page :title="__('dashboard.greeting', ['name' => auth()->user()->name])">
    {{-- Yalnızca etkinlik oluşturabilen kullanıcılarda dolu gelir. --}}
    @isset ($organizedEvents)
        <section class="mb-5" aria-labelledby="organized-events">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h4 mb-0" id="organized-events">{{ __('dashboard.organized') }}</h2>
                <a href="{{ route('manage.events.index') }}">{{ __('dashboard.organized_all') }}</a>
            </div>
            @if ($organizedEvents->isEmpty())
                <x-empty-state icon="calendar2-plus">
                    {{ __('dashboard.organized_empty') }}
                    <a href="{{ route('manage.events.create') }}">{{ __('events.create') }}</a>
                </x-empty-state>
            @else
                <x-event-table :events="$organizedEvents" />
            @endif
        </section>
    @endisset

    <section class="mb-5" aria-labelledby="upcoming-events">
        <h2 class="h4 mb-3" id="upcoming-events">{{ __('dashboard.upcoming') }}</h2>
        @if ($upcomingEvents->isEmpty())
            <x-empty-state icon="calendar2-heart">
                {{ __('dashboard.upcoming_empty') }}
                <a href="{{ route('events.index') }}">{{ __('dashboard.browse') }}</a>
            </x-empty-state>
        @else
            @include('dashboard._events', ['events' => $upcomingEvents])
        @endif
    </section>

    @if ($pastEvents->isNotEmpty())
        <section aria-labelledby="past-events">
            <h2 class="h4 mb-3" id="past-events">{{ __('dashboard.past') }}</h2>
            @include('dashboard._events', ['events' => $pastEvents])
            {{ $pastEvents->links() }}
        </section>
    @endif

    @can('becomeOrganizer', App\Models\User::class)
        <x-card :title="__('dashboard.become_organizer_title')" class="mt-5">
            <p class="text-secondary">{{ __('dashboard.become_organizer_lead') }}</p>
            <form method="POST" action="{{ route('become-organizer') }}">
                @csrf
                <button class="btn btn-outline-primary" type="submit">{{ __('dashboard.become_organizer') }}</button>
            </form>
        </x-card>
    @endcan
</x-page>

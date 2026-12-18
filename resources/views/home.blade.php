<x-layouts.app>
    <section class="hero">
        <div class="container">
            <h1 class="hero__title display-4">{{ __('home.title') }}</h1>
            <p class="hero__lead lead">{{ __('home.lead') }}</p>

            <form class="hero__search mt-4" method="GET" action="{{ route('events.index') }}" role="search">
                <label class="visually-hidden" for="q">{{ __('events.search') }}</label>
                <div class="input-group input-group-lg">
                    <input class="form-control" type="search" id="q" name="q" placeholder="{{ __('events.search') }}" maxlength="100">
                    <button class="btn btn-warning" type="submit">{{ __('common.actions.search') }}</button>
                </div>
            </form>
        </div>
    </section>

    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h2 class="h3 mb-0">{{ __('home.upcoming') }}</h2>
            <a href="{{ route('events.index') }}">{{ __('home.all_events') }}</a>
        </div>

        @if ($categories->isNotEmpty())
            <ul class="list-inline mb-4">
                @foreach ($categories as $slug => $name)
                    <li class="list-inline-item mb-2">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('events.index', ['category' => $slug]) }}">{{ $name }}</a>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($events->isEmpty())
            <x-empty-state icon="calendar2-x">{{ __('home.empty') }}</x-empty-state>
        @else
            <x-event-grid :events="$events" />
        @endif
    </div>
</x-layouts.app>

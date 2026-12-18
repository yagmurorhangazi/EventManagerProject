<x-layouts.app>
    <section class="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-md-7">
                    <h1 class="hero__title">{{ __('home.title') }}</h1>
                    <p class="hero__lead">{{ __('home.lead') }}</p>

                    <form class="hero__search" method="GET" action="{{ route('events.index') }}" role="search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <label class="visually-hidden" for="q">{{ __('events.search') }}</label>
                        <input class="form-control" type="search" id="q" name="q" placeholder="{{ __('events.search') }}" maxlength="100">
                        <button class="btn btn-primary" type="submit">{{ __('common.actions.search') }}</button>
                    </form>
                </div>

                @if ($nextEvent)
                    <div class="col-md-5">
                        <div class="hero__next">
                            <x-event-card :event="$nextEvent" :label="__('home.next_event')" />
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="container pb-4">
        @if ($categories->isNotEmpty())
            <ul class="category-tiles" aria-label="{{ __('categories.title') }}">
                @foreach ($categories as $category)
                    <li>
                        <a class="category-tile category-color--{{ $category->colorIndex() }}" href="{{ route('events.index', ['category' => $category->slug]) }}">
                            <span class="category-tile__icon"><i class="bi bi-{{ $category->icon() }}" aria-hidden="true"></i></span>
                            <span>
                                <strong>{{ $category->name }}</strong>
                                <small>{{ __('home.category_events', ['count' => $category->upcoming_events_count]) }}</small>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($events->isNotEmpty())
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h2 class="h3 mb-0">{{ __('home.upcoming') }}</h2>
                <a class="fw-medium" href="{{ route('events.index') }}">{{ __('home.all_events') }} <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <x-event-grid :events="$events" />
        @elseif (! $nextEvent)
            <div class="pt-5">
                <x-empty-state icon="calendar2-x">{{ __('home.empty') }}</x-empty-state>
            </div>
        @endif

        <x-organizer-callout class="mt-5" :lead="__('home.organize_lead')" />
    </div>
</x-layouts.app>

<x-page
    :title="__('events.title')"
    :eyebrow="__('events.browse_eyebrow')"
    :subtitle="__('events.browse_lead')"
    :panel="auth()->check()"
>
    <x-slot:actions>
        @can('create', App\Models\Event::class)
            <a class="btn btn-primary panel-primary-action" href="{{ route('manage.events.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                {{ __('events.create') }}
            </a>
        @endcan
    </x-slot>

    <div class="event-browser-shell">
        <form method="GET" action="{{ route('events.index') }}" role="search" class="event-filter-panel">
            <div class="event-filter-heading">
                <div class="d-flex align-items-center gap-3">
                    <span class="event-filter-icon"><i class="bi bi-sliders" aria-hidden="true"></i></span>
                    <div>
                        <h2>{{ __('events.filter_title') }}</h2>
                        <p>{{ __('events.filter_lead') }}</p>
                    </div>
                </div>

                @if (request()->hasAny(['q', 'category', 'from', 'to']))
                    <a class="event-clear-filters" href="{{ route('events.index') }}">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                        {{ __('events.clear_filters') }}
                    </a>
                @endif
            </div>

            <div class="row g-3 align-items-start">
                <div class="col-lg-5">
                    <x-form.input
                        name="q"
                        type="search"
                        :label="__('events.search')"
                        :value="request('q')"
                        :placeholder="__('events.search_placeholder')"
                        maxlength="100"
                    />
                </div>
                <div class="col-md-4 col-lg-3">
                    <x-form.select name="category" :label="__('validation.attributes.category_id')" :options="$categories" :value="request('category')" :placeholder="__('events.all_categories')" />
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <x-form.input name="from" type="date" :value="request('from')" />
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <x-form.input name="to" type="date" :value="request('to')" />
                </div>
            </div>

            <div class="event-filter-actions">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    {{ __('events.filter') }}
                </button>
            </div>
        </form>

        <section class="event-results" aria-labelledby="event-results-title">
            <div class="event-results-heading">
                <div>
                    <p class="dashboard-section-kicker">{{ __('events.results_eyebrow') }}</p>
                    <h2 id="event-results-title">{{ __('events.upcoming') }}</h2>
                </div>
                <p>{{ trans_choice('events.results_count', $events->total(), ['count' => $events->total()]) }}</p>
            </div>

            @if ($events->isEmpty())
                <x-empty-state icon="calendar2-x">{{ __('events.empty') }}</x-empty-state>
            @else
                <x-event-grid :events="$events" />
                {{ $events->links() }}
            @endif
        </section>
    </div>
</x-page>

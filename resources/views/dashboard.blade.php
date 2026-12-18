<x-page
    :title="__('dashboard.greeting', ['name' => auth()->user()->name])"
    :eyebrow="__('dashboard.eyebrow')"
    :subtitle="__('dashboard.lead')"
    panel
>
    <x-slot:actions>
        @can('create', App\Models\Event::class)
            <a class="btn btn-primary panel-primary-action" href="{{ route('manage.events.create') }}">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                {{ __('events.create') }}
            </a>
        @else
            <a class="btn btn-primary panel-primary-action" href="{{ route('events.index') }}">
                <i class="bi bi-compass" aria-hidden="true"></i>
                {{ __('dashboard.browse') }}
            </a>
        @endcan
    </x-slot>

    <section class="row g-3 g-xl-4 dashboard-stats" aria-label="{{ __('dashboard.stats.label') }}">
        @foreach ($dashboardStats as $stat)
            <div class="col-sm-6 col-xl">
                <article class="metric-card metric-card--{{ $stat['tone'] }}">
                    <div class="metric-card-icon"><i class="bi bi-{{ $stat['icon'] }}" aria-hidden="true"></i></div>
                    <div>
                        <p class="metric-card-label">{{ $stat['label'] }}</p>
                        <p class="metric-card-value">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                    </div>
                </article>
            </div>
        @endforeach
    </section>

    {{-- Yalnızca etkinlik oluşturabilen kullanıcılarda dolu gelir. --}}
    @isset ($organizedEvents)
        <section class="dashboard-section" aria-labelledby="organized-events">
            <div class="dashboard-section-header">
                <div>
                    <p class="dashboard-section-kicker">{{ __('dashboard.organization') }}</p>
                    <h2 id="organized-events">{{ __('dashboard.organized') }}</h2>
                </div>
                <a class="dashboard-section-link" href="{{ route('manage.events.index') }}">
                    {{ __('dashboard.organized_all') }}
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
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

    <div class="row g-4 dashboard-content-grid">
        <div class="col-xl-8">
            <section class="dashboard-section h-100" aria-labelledby="upcoming-events">
                <div class="dashboard-section-header">
                    <div>
                        <p class="dashboard-section-kicker">{{ __('dashboard.my_schedule') }}</p>
                        <h2 id="upcoming-events">{{ __('dashboard.upcoming') }}</h2>
                    </div>
                    <a class="dashboard-section-link" href="{{ route('events.index') }}">
                        {{ __('dashboard.browse') }}
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                @if ($upcomingEvents->isEmpty())
                    <x-empty-state icon="calendar2-heart">
                        {{ __('dashboard.upcoming_empty') }}
                        <a href="{{ route('events.index') }}">{{ __('dashboard.browse') }}</a>
                    </x-empty-state>
                @else
                    @include('dashboard._events', ['events' => $upcomingEvents])
                @endif
            </section>
        </div>

        <div class="col-xl-4">
            <aside class="dashboard-section dashboard-quick-actions h-100" aria-labelledby="quick-actions-title">
                <div class="dashboard-section-header">
                    <div>
                        <p class="dashboard-section-kicker">{{ __('dashboard.shortcuts') }}</p>
                        <h2 id="quick-actions-title">{{ __('dashboard.quick_actions') }}</h2>
                    </div>
                </div>
                <div class="quick-action-list">
                    <a href="{{ route('events.index') }}">
                        <span class="quick-action-icon"><i class="bi bi-compass" aria-hidden="true"></i></span>
                        <span><strong>{{ __('dashboard.discover_title') }}</strong><small>{{ __('dashboard.discover_lead') }}</small></span>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                    @can('create', App\Models\Event::class)
                        <a href="{{ route('manage.events.create') }}">
                            <span class="quick-action-icon quick-action-icon--violet"><i class="bi bi-plus-lg" aria-hidden="true"></i></span>
                            <span><strong>{{ __('events.create') }}</strong><small>{{ __('dashboard.create_lead') }}</small></span>
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </a>
                    @endcan
                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('admin.users.index') }}">
                            <span class="quick-action-icon quick-action-icon--success"><i class="bi bi-people" aria-hidden="true"></i></span>
                            <span><strong>{{ __('users.title') }}</strong><small>{{ __('dashboard.users_lead') }}</small></span>
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </a>
                    @endcan
                    <a href="{{ route('profile.edit') }}">
                        <span class="quick-action-icon quick-action-icon--slate"><i class="bi bi-person" aria-hidden="true"></i></span>
                        <span><strong>{{ __('common.nav.profile') }}</strong><small>{{ __('dashboard.profile_lead') }}</small></span>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                </div>
            </aside>
        </div>
    </div>

    @if ($pastEvents->isNotEmpty())
        <section class="dashboard-section" aria-labelledby="past-events">
            <div class="dashboard-section-header">
                <div>
                    <p class="dashboard-section-kicker">{{ __('dashboard.archive') }}</p>
                    <h2 id="past-events">{{ __('dashboard.past') }}</h2>
                </div>
            </div>
            @include('dashboard._events', ['events' => $pastEvents])
            {{ $pastEvents->links() }}
        </section>
    @endif

    @can('becomeOrganizer', App\Models\User::class)
        <section class="organizer-callout">
            <div class="organizer-callout-icon"><i class="bi bi-stars" aria-hidden="true"></i></div>
            <div class="organizer-callout-copy">
                <p class="dashboard-section-kicker">{{ __('dashboard.grow') }}</p>
                <h2>{{ __('dashboard.become_organizer_title') }}</h2>
                <p>{{ __('dashboard.become_organizer_lead') }}</p>
            </div>
            <form method="POST" action="{{ route('become-organizer') }}">
                @csrf
                <button class="btn btn-light" type="submit">{{ __('dashboard.become_organizer') }}</button>
            </form>
        </section>
    @endcan
</x-page>

@php
    $user = auth()->user();
    $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<aside class="offcanvas-lg offcanvas-start panel-sidebar" tabindex="-1" id="panel-sidebar" aria-labelledby="panel-sidebar-label">
    <div class="offcanvas-header panel-sidebar-mobile-header">
        <a class="panel-brand" href="{{ route('dashboard') }}" id="panel-sidebar-label">
            <span class="panel-brand-mark"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
            <span>{{ config('app.name') }}</span>
        </a>
        <button class="btn-close btn-close-white" type="button" data-bs-dismiss="offcanvas" data-bs-target="#panel-sidebar" aria-label="{{ __('common.actions.close') }}"></button>
    </div>

    <div class="offcanvas-body panel-sidebar-body">
        <a class="panel-brand d-none d-lg-flex" href="{{ route('dashboard') }}">
            <span class="panel-brand-mark"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
            <span>{{ config('app.name') }}</span>
        </a>

        <nav class="panel-navigation" aria-label="{{ __('common.nav.panel_label') }}">
            <p class="panel-nav-heading">{{ __('common.nav.general') }}</p>
            <a class="panel-nav-link" href="{{ route('home') }}">
                <i class="bi bi-house" aria-hidden="true"></i>
                <span>{{ __('common.nav.home') }}</span>
            </a>
            <a @class(['panel-nav-link', 'active' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                <span>{{ __('common.nav.dashboard') }}</span>
            </a>
            <a @class(['panel-nav-link', 'active' => request()->routeIs('events.*')]) href="{{ route('events.index') }}" @if(request()->routeIs('events.*')) aria-current="page" @endif>
                <i class="bi bi-calendar2-event" aria-hidden="true"></i>
                <span>{{ __('events.title') }}</span>
            </a>

            @can('create', App\Models\Event::class)
                <p class="panel-nav-heading">{{ __('common.nav.organization') }}</p>
                <a @class(['panel-nav-link', 'active' => request()->routeIs('manage.events.index', 'manage.events.edit', 'manage.events.attendees.*')]) href="{{ route('manage.events.index') }}" @if(request()->routeIs('manage.events.index', 'manage.events.edit', 'manage.events.attendees.*')) aria-current="page" @endif>
                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                    <span>{{ __('events.mine') }}</span>
                </a>
                <a @class(['panel-nav-link', 'active' => request()->routeIs('manage.events.create')]) href="{{ route('manage.events.create') }}" @if(request()->routeIs('manage.events.create')) aria-current="page" @endif>
                    <i class="bi bi-plus-circle" aria-hidden="true"></i>
                    <span>{{ __('events.create') }}</span>
                </a>
            @endcan

            @can('viewAny', App\Models\User::class)
                <p class="panel-nav-heading">{{ __('common.nav.management') }}</p>
                <a @class(['panel-nav-link', 'active' => request()->routeIs('admin.events.*')]) href="{{ route('admin.events.index') }}" @if(request()->routeIs('admin.events.*')) aria-current="page" @endif>
                    <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                    <span>{{ __('events.all') }}</span>
                </a>
                <a @class(['panel-nav-link', 'active' => request()->routeIs('admin.users.*')]) href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>{{ __('users.title') }}</span>
                </a>
                <a @class(['panel-nav-link', 'active' => request()->routeIs('admin.categories.*')]) href="{{ route('admin.categories.index') }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>
                    <i class="bi bi-tags" aria-hidden="true"></i>
                    <span>{{ __('categories.title') }}</span>
                </a>
            @endcan
        </nav>

        <div class="panel-sidebar-footer">
            <a class="panel-user" href="{{ route('profile.edit') }}">
                <span class="panel-avatar" aria-hidden="true">{{ $initial }}</span>
                <span class="panel-user-copy">
                    <strong>{{ $user->name }}</strong>
                    <small>{{ $user->role->label() }}</small>
                </span>
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="panel-logout" type="submit">
                    <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
                    <span>{{ __('common.nav.logout') }}</span>
                </button>
            </form>
        </div>
    </div>
</aside>

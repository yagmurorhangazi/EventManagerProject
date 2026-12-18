@php($userInitial = auth()->check() ? mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) : null)

<nav class="navbar navbar-expand-lg public-navbar" aria-label="{{ __('common.nav.label') }}">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="public-brand-mark"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
            <span>{{ config('app.name') }}</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav"
                aria-controls="main-nav" aria-expanded="false" aria-label="{{ __('common.nav.toggle') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="main-nav" class="collapse navbar-collapse">
            <ul class="navbar-nav public-navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <x-nav-link route="events.index">{{ __('events.title') }}</x-nav-link>
                @guest
                    <x-nav-link route="login">{{ __('common.nav.login') }}</x-nav-link>
                    <li class="nav-item">
                        <a class="btn btn-primary public-navbar-cta mt-2 mt-lg-0" href="{{ route('register') }}">{{ __('common.nav.register') }}</a>
                    </li>
                @else
                    <x-nav-link route="dashboard">{{ __('common.nav.dashboard') }}</x-nav-link>
                    @can('create', App\Models\Event::class)
                        <x-nav-link route="manage.events.index">{{ __('events.mine') }}</x-nav-link>
                    @endcan
                    @can('viewAny', App\Models\User::class)
                        <li class="nav-item dropdown">
                            <button @class(['nav-link dropdown-toggle', 'active' => request()->routeIs('admin.*')]) type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ __('common.nav.admin') }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('admin.events.index') }}">{{ __('events.all') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">{{ __('users.title') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">{{ __('categories.title') }}</a></li>
                            </ul>
                        </li>
                    @endcan
                    <li class="nav-item dropdown">
                        <button class="public-account-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="public-account-avatar" aria-hidden="true">{{ $userInitial }}</span>
                            <span class="public-account-copy">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>{{ auth()->user()->role->label() }}</small>
                            </span>
                            <i class="bi bi-chevron-down" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end public-account-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('common.nav.profile') }}</a></li>
                            @can('becomeOrganizer', App\Models\User::class)
                                <li>
                                    <form method="POST" action="{{ route('become-organizer') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">{{ __('dashboard.become_organizer') }}</button>
                                    </form>
                                </li>
                            @endcan
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">{{ __('common.nav.logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

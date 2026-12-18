@props(['title' => null])

@php
    $user = auth()->user();
    $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<header class="panel-topbar">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <button class="panel-menu-button d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#panel-sidebar" aria-controls="panel-sidebar" aria-label="{{ __('common.nav.toggle') }}">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>
        {{-- Telefonda yeri düğmelere kalır; başlık zaten sayfanın içinde de yazar. --}}
        <div class="min-w-0 d-none d-sm-block">
            <p class="panel-topbar-context mb-0">{{ __('common.nav.workspace') }}</p>
            <p class="panel-topbar-title mb-0 text-truncate">{{ $title ?? config('app.name') }}</p>
        </div>
    </div>

    <div class="d-flex align-items-center flex-shrink-0 gap-2 gap-sm-3">
        <a class="panel-topbar-action" href="{{ route('home') }}">
            <i class="bi bi-house d-none d-sm-inline" aria-hidden="true"></i>
            {{ __('common.nav.home') }}
        </a>
        @unless (request()->routeIs('events.index'))
            <a class="panel-topbar-action" href="{{ route('events.index') }}">
                <i class="bi bi-calendar2-event d-none d-sm-inline" aria-hidden="true"></i>
                {{ __('events.title') }}
            </a>
        @endunless
        <div class="dropdown">
            <button class="panel-account-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="panel-avatar panel-avatar--small" aria-hidden="true">{{ $initial }}</span>
                <span class="d-none d-md-block text-start">
                    <strong>{{ $user->name }}</strong>
                    <small>{{ $user->role->label() }}</small>
                </span>
                <i class="bi bi-chevron-down d-none d-md-block" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end panel-account-menu">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2" aria-hidden="true"></i>{{ __('common.nav.profile') }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-left me-2" aria-hidden="true"></i>{{ __('common.nav.logout') }}</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

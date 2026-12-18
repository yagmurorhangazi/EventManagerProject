<footer class="border-top bg-white py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3 small text-secondary">
        <span>&copy; {{ now()->year }} {{ config('app.name') }}</span>
        <ul class="list-inline mb-0">
            <li class="list-inline-item"><a class="link-secondary" href="{{ route('events.index') }}">{{ __('events.title') }}</a></li>
            @guest
                <li class="list-inline-item ms-3"><a class="link-secondary" href="{{ route('login') }}">{{ __('common.nav.login') }}</a></li>
                <li class="list-inline-item ms-3"><a class="link-secondary" href="{{ route('register') }}">{{ __('common.nav.register') }}</a></li>
            @else
                <li class="list-inline-item ms-3"><a class="link-secondary" href="{{ route('dashboard') }}">{{ __('common.nav.dashboard') }}</a></li>
            @endguest
        </ul>
    </div>
</footer>

<x-layouts.auth :title="__('auth.login.title')">
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <x-form.input name="email" type="email" autocomplete="username" required autofocus />
        <x-form.input name="password" type="password" autocomplete="current-password" required />
        <x-form.checkbox name="remember" :label="__('auth.login.remember')" />
        <button class="btn btn-primary w-100" type="submit">{{ __('auth.login.submit') }}</button>
    </form>
    <p class="text-center mt-3 mb-0">
        <a href="{{ route('password.request') }}">{{ __('auth.login.forgot') }}</a>
    </p>

    <x-slot:footer>
        {{ __('auth.login.no_account') }} <a href="{{ route('register') }}">{{ __('common.nav.register') }}</a>
    </x-slot>
</x-layouts.auth>

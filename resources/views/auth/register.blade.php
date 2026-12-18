<x-layouts.auth :title="__('auth.register.title')" :lead="__('auth.register.lead')">
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <x-form.input name="name" autocomplete="name" maxlength="255" required autofocus />
        <x-form.input name="email" type="email" autocomplete="username" maxlength="255" required />
        <x-form.input name="password" type="password" autocomplete="new-password" :help="__('auth.password_help')" required />
        <x-form.input name="password_confirmation" type="password" autocomplete="new-password" required />
        <button class="btn btn-primary w-100" type="submit">{{ __('auth.register.submit') }}</button>
    </form>

    <x-slot:footer>
        {{ __('auth.register.has_account') }} <a href="{{ route('login') }}">{{ __('common.nav.login') }}</a>
    </x-slot>
</x-layouts.auth>

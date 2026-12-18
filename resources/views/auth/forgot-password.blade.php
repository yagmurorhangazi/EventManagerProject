<x-layouts.auth :title="__('auth.forgot.title')" :lead="__('auth.forgot.lead')">
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <x-form.input name="email" type="email" autocomplete="username" required autofocus />
        <button class="btn btn-primary w-100" type="submit">{{ __('auth.forgot.submit') }}</button>
    </form>

    <x-slot:footer>
        <a href="{{ route('login') }}">{{ __('auth.forgot.back') }}</a>
    </x-slot>
</x-layouts.auth>

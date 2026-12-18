<x-layouts.auth :title="__('auth.confirm.title')" :lead="__('auth.confirm.lead')">
    <form method="POST" action="{{ route('password.confirm.store') }}">
        @csrf
        <x-form.input name="password" type="password" autocomplete="current-password" required autofocus />
        <button class="btn btn-primary w-100" type="submit">{{ __('auth.confirm.submit') }}</button>
    </form>
</x-layouts.auth>

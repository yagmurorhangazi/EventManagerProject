<x-layouts.auth :title="__('auth.reset.title')">
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-form.input name="email" type="email" :value="$request->query('email')" autocomplete="username" required />
        <x-form.input name="password" type="password" autocomplete="new-password" :help="__('auth.password_help')" required autofocus />
        <x-form.input name="password_confirmation" type="password" autocomplete="new-password" required />
        <button class="btn btn-primary w-100" type="submit">{{ __('auth.reset.submit') }}</button>
    </form>
</x-layouts.auth>

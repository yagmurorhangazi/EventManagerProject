@use('App\Enums\UserRole')

<x-layouts.auth :title="__('auth.register.title')" :lead="__('auth.register.lead')">
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <fieldset class="mb-3">
            <legend class="form-label fs-6 fw-medium">{{ __('auth.register.role') }}</legend>
            <div class="row g-2">
                @foreach (UserRole::availableAtSignup() as $role)
                    <div class="col-sm-6">
                        <input class="btn-check" type="radio" name="role" id="role-{{ $role->value }}" value="{{ $role->value }}"
                               @checked(old('role', request('role', UserRole::Attendee->value)) === $role->value) required>
                        <label class="btn btn-outline-primary w-100 h-100 p-3 text-start" for="role-{{ $role->value }}">
                            <span class="d-block fw-bold">{{ $role->label() }}</span>
                            <span class="d-block small">{{ __("auth.register.role_help.{$role->value}") }}</span>
                        </label>
                    </div>
                @endforeach
            </div>
            @error('role')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            <div class="form-text">{{ __('auth.register.role_note') }}</div>
        </fieldset>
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

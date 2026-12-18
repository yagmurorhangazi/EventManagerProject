<x-page :title="__('profile.title')" panel>
    @unless ($user->hasVerifiedEmail())
        <x-alert type="warning">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                {{ __('profile.unverified') }}
                <button class="btn btn-link alert-link p-0 align-baseline" type="submit">{{ __('auth.verify.resend') }}</button>
            </form>
        </x-alert>
    @endunless

    <div class="row g-4">
        <div class="col-lg-6">
            <x-card :title="__('profile.information.title')" class="h-100">
                <form method="POST" action="{{ route('user-profile-information.update') }}">
                    @csrf
                    @method('PUT')
                    <x-form.input name="name" :value="$user->name" bag="updateProfileInformation" autocomplete="name" maxlength="255" required />
                    <x-form.input name="email" type="email" :value="$user->email" bag="updateProfileInformation" autocomplete="email" maxlength="255" :help="__('profile.information.email_help')" required />
                    <button class="btn btn-primary" type="submit">{{ __('profile.information.submit') }}</button>
                </form>
            </x-card>
        </div>
        <div class="col-lg-6">
            <x-card :title="__('profile.password.title')" class="h-100">
                <form method="POST" action="{{ route('user-password.update') }}">
                    @csrf
                    @method('PUT')
                    <x-form.input name="current_password" type="password" bag="updatePassword" autocomplete="current-password" required />
                    <x-form.input name="password" type="password" :label="__('profile.password.new')" bag="updatePassword" autocomplete="new-password" :help="__('auth.password_help')" required />
                    <x-form.input name="password_confirmation" type="password" bag="updatePassword" autocomplete="new-password" required />
                    <button class="btn btn-primary" type="submit">{{ __('profile.password.submit') }}</button>
                </form>
            </x-card>
        </div>
    </div>
</x-page>

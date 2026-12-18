<x-layouts.auth :title="__('auth.verify.title')" :lead="__('auth.verify.lead', ['email' => auth()->user()->email])">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn btn-primary w-100" type="submit">{{ __('auth.verify.resend') }}</button>
    </form>

    <x-slot:footer>
        {{ __('auth.verify.wrong_email') }} <a href="{{ route('profile.edit') }}">{{ __('auth.verify.edit_profile') }}</a>
    </x-slot>
</x-layouts.auth>

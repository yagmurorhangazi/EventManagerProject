@if (! $event->isOpenForRegistration())
    <p class="text-secondary mt-3 mb-0">{{ __('events.registration_closed') }}</p>
@elseif ($isRegistered)
    <x-card class="mt-3">
        <p class="fw-medium text-success">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ __('events.registered') }}
        </p>
        <x-cancel-registration :event="$event" class="w-100" />
    </x-card>
@elseif (! $event->isFull())
    @guest
        <a class="btn btn-primary btn-lg w-100 mt-3" href="{{ route('register') }}">{{ __('events.sign_up_to_join') }}</a>
        <p class="text-center text-secondary mt-2 mb-0">
            {{ __('events.already_member') }} <a href="{{ route('login') }}">{{ __('common.nav.login') }}</a>
        </p>
    @elseif (! auth()->user()->hasVerifiedEmail())
        <a class="btn btn-primary btn-lg w-100 mt-3" href="{{ route('verification.notice') }}">{{ __('events.verify_to_join') }}</a>
    @else
        <form method="POST" action="{{ route('events.registration.store', $event) }}">
            @csrf
            <button class="btn btn-primary btn-lg w-100 mt-3" type="submit">{{ __('events.register') }}</button>
        </form>
    @endguest
@endif

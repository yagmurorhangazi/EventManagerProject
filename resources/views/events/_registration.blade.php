@if (! $event->isOpenForRegistration())
    <p class="text-secondary mt-3 mb-0">{{ __('events.registration_closed') }}</p>
@elseif ($isRegistered)
    <x-card class="mt-3">
        <p class="fw-medium text-success">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ __('events.registered') }}
        </p>
        <x-confirm-modal
            class="w-100"
            id="cancel-registration"
            :title="__('events.cancel_registration')"
            :action="route('events.registration.destroy', $event)"
            :trigger="__('events.cancel_registration')"
        >
            {{ __('events.cancel_registration_confirm') }}
        </x-confirm-modal>
    </x-card>
@elseif (! $event->isFull())
    {{-- Giriş yapmamış ziyaretçi de bu düğmeyi görür: auth middleware'i girişe yönlendirir, girişten sonra bu sayfaya döner. --}}
    <form method="POST" action="{{ route('events.registration.store', $event) }}">
        @csrf
        <button class="btn btn-primary btn-lg w-100 mt-3" type="submit">{{ __('events.register') }}</button>
    </form>
@endif

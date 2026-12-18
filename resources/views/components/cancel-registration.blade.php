@props(['event'])

<x-confirm-modal
    {{ $attributes }}
    id="cancel-registration-{{ $event->id }}"
    :title="__('events.cancel_registration')"
    :action="route('events.registration.destroy', $event)"
    :trigger="__('events.cancel_registration')"
>
    {{ __('events.cancel_registration_confirm') }}
</x-confirm-modal>

@props(['event'])

{{-- Kayda kapalı etkinlikte boş yer sayısı yanıltıcı olur. --}}
@if ($event->isOpenForRegistration())
    @if ($event->isFull())
        <span class="text-danger">{{ __('events.full') }}</span>
    @else
        <span class="text-success">{{ trans_choice('events.remaining', $event->remainingSeats()) }}</span>
    @endif
@endif

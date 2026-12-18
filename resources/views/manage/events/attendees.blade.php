<x-page :title="__('attendees.title')" panel>
    @if ($registrations->isNotEmpty())
        <x-slot:actions>
            <a class="btn btn-primary" href="{{ route('manage.events.attendees.export', $event) }}">
                <i class="bi bi-download" aria-hidden="true"></i> {{ __('attendees.export') }}
            </a>
        </x-slot>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <a class="fw-medium" href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
            <div class="text-secondary small"><x-event-time :event="$event" /></div>
        </div>
        <x-occupancy :event="$event" />
    </div>

    @if ($registrations->isEmpty())
        <x-empty-state icon="people">{{ __('attendees.empty') }}</x-empty-state>
    @else
        <x-table :has-actions="false" :headings="[__('validation.attributes.name'), __('validation.attributes.email'), __('attendees.registered_at')]">
            @foreach ($registrations as $registration)
                <tr>
                    <td class="fw-medium">{{ $registration->user->name }}</td>
                    <td class="text-secondary">{{ $registration->user->email }}</td>
                    <td class="text-nowrap">{{ $registration->registeredAt()->isoFormat('D MMM YYYY HH:mm') }}</td>
                </tr>
            @endforeach
        </x-table>
        {{ $registrations->links() }}
    @endif
</x-page>

{{-- Panel, organizatörün kendi listesi ve adminin tüm etkinlikler listesi aynı tabloyu kullanır. --}}
@props(['events', 'showOrganizer' => false])

<x-table :headings="array_filter([
    __('events.event'),
    $showOrganizer ? __('events.organizer') : null,
    __('validation.attributes.starts_at'),
    __('validation.attributes.status'),
    __('events.occupancy'),
])">
    @foreach ($events as $event)
        <tr>
            <td>
                <a class="fw-medium" href="{{ route('events.show', $event) }}">{{ $event->title }}</a><br>
                <span class="text-secondary small">{{ $event->category->name }}</span>
            </td>
            @if ($showOrganizer)
                <td>{{ $event->organizer->name }}</td>
            @endif
            <td class="text-nowrap">{{ $event->starts_at->isoFormat('D MMM YYYY HH:mm') }}</td>
            <td><x-status-badge :status="$event->status" /></td>
            <td><x-occupancy :event="$event" /></td>
            <td class="text-end text-nowrap">
                @can('viewAttendees', $event)
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('manage.events.attendees.index', $event) }}">{{ __('attendees.title') }}</a>
                @endcan
                @can('update', $event)
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('manage.events.edit', $event) }}">{{ __('common.actions.edit') }}</a>
                @endcan
                @can('cancel', $event)
                    <x-confirm-modal
                        class="btn-sm"
                        id="cancel-event-{{ $event->id }}"
                        method="PATCH"
                        :title="__('events.cancel_title')"
                        :action="route('manage.events.cancel', $event)"
                        :trigger="__('events.cancel')"
                    >
                        {{ __('events.cancel_confirm', ['title' => $event->title]) }}
                    </x-confirm-modal>
                @endcan
                @can('delete', $event)
                    <x-confirm-modal
                        class="btn-sm"
                        id="delete-event-{{ $event->id }}"
                        :title="__('events.delete_title')"
                        :action="route('manage.events.destroy', $event)"
                        :trigger="__('common.actions.delete')"
                    >
                        {{ __('events.delete_confirm', ['title' => $event->title]) }}
                    </x-confirm-modal>
                @endcan
            </td>
        </tr>
    @endforeach
</x-table>

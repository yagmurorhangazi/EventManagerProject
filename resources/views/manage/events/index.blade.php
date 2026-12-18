<x-page :title="__('events.mine')" panel>
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('manage.events.create') }}">{{ __('events.create') }}</a>
    </x-slot>

    @if ($events->isEmpty())
        <x-empty-state icon="calendar2-plus">{{ __('events.mine_empty') }}</x-empty-state>
    @else
        <x-event-table :events="$events" />
        {{ $events->links() }}
    @endif
</x-page>

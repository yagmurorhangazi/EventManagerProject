@use('App\Enums\EventStatus')

<x-page :title="__('events.all')" panel>
    <form class="row gx-3 align-items-start mb-3" method="GET" action="{{ route('admin.events.index') }}" role="search">
        <div class="col-sm-6 col-lg-4">
            <x-form.input name="q" type="search" :label="__('events.search')" :value="request('q')" maxlength="100" />
        </div>
        <div class="col-sm-4 col-lg-3">
            <x-form.select name="status" :options="EventStatus::options()" :value="request('status')" :placeholder="__('events.all_statuses')" />
        </div>
        <div class="col-sm-2 filter-actions">
            <button class="btn btn-primary" type="submit">{{ __('events.filter') }}</button>
        </div>
    </form>

    @if ($events->isEmpty())
        <x-empty-state icon="calendar2-x">{{ __('events.empty') }}</x-empty-state>
    @else
        <x-event-table :events="$events" show-organizer />
        {{ $events->links() }}
    @endif
</x-page>

<x-page :title="__('events.title')">
    <form method="GET" action="{{ route('events.index') }}" role="search" class="mb-4">
        <div class="row gx-3 align-items-start">
            <div class="col-lg-4">
                <x-form.input name="q" type="search" :label="__('events.search')" :value="request('q')" maxlength="100" />
            </div>
            <div class="col-sm-6 col-lg-2">
                <x-form.select name="category" :label="__('validation.attributes.category_id')" :options="$categories" :value="request('category')" :placeholder="__('events.all_categories')" />
            </div>
            <div class="col-6 col-sm-3 col-lg-2">
                <x-form.input name="from" type="date" :value="request('from')" />
            </div>
            <div class="col-6 col-sm-3 col-lg-2">
                <x-form.input name="to" type="date" :value="request('to')" />
            </div>
            <div class="col-lg-2 filter-actions">
                <button class="btn btn-primary" type="submit">{{ __('events.filter') }}</button>
                @if (request()->hasAny(['q', 'category', 'from', 'to']))
                    <a class="btn btn-link" href="{{ route('events.index') }}">{{ __('events.clear_filters') }}</a>
                @endif
            </div>
        </div>
    </form>

    @if ($events->isEmpty())
        <x-empty-state icon="calendar2-x">{{ __('events.empty') }}</x-empty-state>
    @else
        <x-event-grid :events="$events" />
        {{ $events->links() }}
    @endif
</x-page>

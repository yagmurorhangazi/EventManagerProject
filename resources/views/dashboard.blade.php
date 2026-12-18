<x-page :title="__('dashboard.greeting', ['name' => auth()->user()->name])">
    <p class="text-secondary">{{ __('dashboard.lead') }}</p>
</x-page>

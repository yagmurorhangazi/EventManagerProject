<x-layouts.app :title="__('dashboard.title')">
    <div class="container py-5">
        <x-flash />

        <h1 class="h2 mb-2">{{ __('dashboard.greeting', ['name' => auth()->user()->name]) }}</h1>
        <p class="text-secondary">{{ __('dashboard.lead') }}</p>
    </div>
</x-layouts.app>

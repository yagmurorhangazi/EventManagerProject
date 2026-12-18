@props(['title', 'lead' => null])

<x-layouts.app :title="$title">
    <div class="container auth-panel py-5">
        <h1 @class(['h2', $lead ? 'mb-2' : 'mb-4'])>{{ $title }}</h1>
        @if ($lead)
            <p class="text-secondary mb-4">{{ $lead }}</p>
        @endif

        <x-flash />

        <div class="card">
            <div class="card-body p-4">
                {{ $slot }}
            </div>
        </div>

        @isset($footer)
            <p class="text-center text-secondary mt-4 mb-0">{{ $footer }}</p>
        @endisset
    </div>
</x-layouts.app>

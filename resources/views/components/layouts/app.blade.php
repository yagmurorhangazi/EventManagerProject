@props(['title' => null, 'head' => null, 'panel' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · '.config('app.name') : config('app.name') }}</title>
    {{ $head }}
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body @class(['app-shell', 'panel-body' => $panel])>
    <a class="skip-link btn btn-warning visually-hidden-focusable" href="#main">{{ __('common.skip_to_content') }}</a>

    @if ($panel)
        <div class="panel-shell">
            <x-panel-sidebar />

            <div class="panel-workspace">
                <x-panel-topbar :title="$title" />

                <main id="main" class="panel-main">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        <x-navbar />

        <main id="main" class="app-main">
            {{ $slot }}
        </main>

        <x-footer />
    @endif
</body>
</html>

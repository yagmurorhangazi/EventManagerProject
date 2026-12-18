{{-- Veritabanı ya da oturum çalışmadığında da açılabilmeli: bu yüzden ortak şablonu, menüyü ve auth() çağrısını kullanmaz. --}}
@props(['code'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __("errors.{$code}.title") }} · {{ config('app.name') }}</title>
    @vite('resources/scss/app.scss')
</head>
<body class="app-shell">
    <main class="app-main container d-flex flex-column justify-content-center align-items-center text-center py-5">
        <p class="display-1 text-primary mb-2">{{ $code }}</p>
        <h1 class="h2">{{ __("errors.{$code}.title") }}</h1>
        <p class="text-secondary mb-4">{{ __("errors.{$code}.message") }}</p>
        <a class="btn btn-primary" href="{{ route('home') }}">{{ __('errors.home') }}</a>
    </main>

    <x-footer />
</body>
</html>

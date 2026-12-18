{{-- Oturum açmış kullanıcı sayfalarının ortak iskeleti: başlık, sağdaki işlemler ve bildirimler. --}}
@props(['title', 'actions' => null])

<x-layouts.app :title="$title">
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h1 class="h2 mb-0">{{ $title }}</h1>
            {{ $actions }}
        </div>

        <x-flash />

        {{ $slot }}
    </div>
</x-layouts.app>

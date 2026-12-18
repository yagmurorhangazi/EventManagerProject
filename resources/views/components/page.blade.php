{{-- İçerik sayfalarının ortak iskeleti: başlık, açıklama, sağdaki işlemler ve bildirimler. --}}
@props(['title', 'actions' => null, 'subtitle' => null, 'eyebrow' => null, 'panel' => false])

<x-layouts.app :title="$title" :panel="$panel">
    <div @class(['container py-5' => ! $panel, 'container-fluid panel-page' => $panel])>
        <div @class(['d-flex flex-wrap justify-content-between align-items-center gap-3', 'mb-4' => ! $panel, 'panel-page-header' => $panel])>
            <div>
                @if ($eyebrow)
                    <p class="page-eyebrow">{{ $eyebrow }}</p>
                @endif
                <h1 @class(['mb-0', 'h2' => ! $panel, 'panel-page-title' => $panel])>{{ $title }}</h1>
                @if ($subtitle)
                    <p @class(['text-secondary mb-0', 'mt-2' => ! $panel, 'panel-page-subtitle' => $panel])>{{ $subtitle }}</p>
                @endif
            </div>
            {{ $actions }}
        </div>

        <x-flash />

        {{ $slot }}
    </div>
</x-layouts.app>

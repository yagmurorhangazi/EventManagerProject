@props(['title' => null])

<section {{ $attributes->class('card') }}>
    <div class="card-body p-4">
        @if ($title)
            <h2 class="h5 mb-3">{{ $title }}</h2>
        @endif
        {{ $slot }}
    </div>
</section>

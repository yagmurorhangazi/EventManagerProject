@props(['event'])

{{-- Düğmeleri resources/js/share.js çalıştırır; JavaScript olmasa da bağlantı kutudan seçilip kopyalanabilir. --}}
<x-card {{ $attributes }} :title="__('events.share.title')" data-share>
    <div class="input-group">
        <input class="form-control" type="text" value="{{ route('events.show', $event) }}" readonly
               aria-label="{{ __('events.share.link') }}" data-share-link>
        <button class="btn btn-outline-secondary" type="button" data-share-copy>{{ __('events.share.copy') }}</button>
    </div>
    <p class="small text-success mt-2 mb-0" role="status" data-share-copied data-message="{{ __('events.share.copied') }}"></p>
    <button class="btn btn-outline-secondary w-100 mt-3" type="button" data-share-native hidden>
        <i class="bi bi-share" aria-hidden="true"></i> {{ __('events.share.native') }}
    </button>
</x-card>

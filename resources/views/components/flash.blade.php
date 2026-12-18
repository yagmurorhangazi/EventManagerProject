{{-- Fortify oturuma bazen bir anahtar (password-updated), bazen hazır metin yazar; ikisi de desteklenir. --}}
@if ($status = session('status'))
    <x-alert type="success">
        {{ Lang::has("flash.{$status}") ? __("flash.{$status}") : $status }}
    </x-alert>
@endif

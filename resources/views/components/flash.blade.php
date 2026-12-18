{{-- Durum kodları (password-updated gibi) lang/tr/flash.php içinde çevrilir; Fortify'ın hazır metinleri olduğu gibi gösterilir. --}}
@if ($status = session('status'))
    <x-alert type="success">
        {{ Lang::has("flash.{$status}") ? __("flash.{$status}") : $status }}
    </x-alert>
@endif

{{-- BusinessRuleException mesajları --}}
@if ($error = session('error'))
    <x-alert type="danger">{{ $error }}</x-alert>
@endif

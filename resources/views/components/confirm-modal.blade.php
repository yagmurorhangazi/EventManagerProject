{{-- Geri dönüşü zor işlemler için: düğme, onay penceresi ve formu birlikte üretir. --}}
@props(['id', 'title', 'action', 'trigger', 'method' => 'DELETE', 'submit' => null])

<button {{ $attributes->class('btn btn-outline-danger')->merge(['type' => 'button']) }} data-bs-toggle="modal" data-bs-target="#{{ $id }}">{{ $trigger }}</button>

<div class="modal fade text-start" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ $action }}">
            @csrf
            @method($method)
            <div class="modal-header">
                <h2 class="modal-title h5" id="{{ $id }}-title">{{ $title }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('common.actions.close') }}"></button>
            </div>
            <div class="modal-body">{{ $slot }}</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('common.actions.cancel') }}</button>
                <button type="submit" class="btn btn-danger">{{ $submit ?? $trigger }}</button>
            </div>
        </form>
    </div>
</div>

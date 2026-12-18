@props(['icon' => 'inbox'])

<div class="card">
    <div class="card-body text-center text-secondary py-5">
        <i class="bi bi-{{ $icon }} fs-1" aria-hidden="true"></i>
        <p class="mt-2 mb-0">{{ $slot }}</p>
    </div>
</div>

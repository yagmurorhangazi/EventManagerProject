@props(['type' => 'info'])

<div {{ $attributes->class(['alert', "alert-{$type}"])->merge(['role' => $type === 'danger' ? 'alert' : 'status']) }}>
    {{ $slot }}
</div>

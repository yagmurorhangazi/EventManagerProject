@props(['route'])

@php($active = request()->routeIs($route))

<li class="nav-item">
    <a {{ $attributes->class(['nav-link', 'active' => $active])->merge(['href' => route($route), 'aria-current' => $active ? 'page' : null]) }}>{{ $slot }}</a>
</li>

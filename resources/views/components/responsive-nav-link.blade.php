@props(['active'])

@php
    $classes = ($active ?? false) ? 'nav-link nav-link--mobile is-active' : 'nav-link nav-link--mobile';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

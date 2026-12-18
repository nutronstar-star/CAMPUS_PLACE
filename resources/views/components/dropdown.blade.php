@props(['align' => 'right', 'width' => '48', 'contentClasses' => ''])

@php
    $alignmentClasses = match ($align) {
        'left' => 'dropdown__menu--left',
        default => '',
    };
@endphp

<div class="dropdown" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open" x-cloak class="dropdown__menu {{ $alignmentClasses }}" @click="open = false">
        {{ $content }}
    </div>
</div>

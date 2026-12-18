@props([
    'name',
    'show' => false,
    'maxWidth' => 'md',
])

<div
    x-data="{
        show: @js($show),
        init() {
            $watch('show', value => document.body.classList.toggle('overflow-hidden', value));
        },
    }"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    x-cloak
    class="modal"
    role="dialog"
    aria-modal="true"
>
    <div class="modal__backdrop" x-on:click="show = false"></div>

    <div class="modal__panel">
        <div class="modal__body">
            {{ $slot }}
        </div>
    </div>
</div>

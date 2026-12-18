@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert--success']) }} role="status">
        <x-icon name="check-circle" />
        <div>{{ $status }}</div>
    </div>
@endif

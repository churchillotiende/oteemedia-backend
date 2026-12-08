@props([
    'size' => 'md'
])

<div class="btn-toolbar">
    <div class="btn-group btn-group-{{ $size }}">
        {{ $slot }}
    </div>
</div>

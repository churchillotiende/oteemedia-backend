@props([
    'type' => 'button',
    'color' => 'primary',
    'size' => 'md',
    'text' => '',
    'outline' => '',
    'icon' => '',
    'ricon' => ''
])

<button type="{{ $type }}" class="btn btn{{ $outline ? '-outline' : '' }}-{{ $color }} btn-{{ $size }} {{ $attributes->get('class') }}"
    {{ $attributes->except('class') }} wire:loading.attr="disabled">

    <i class="{{ $icon }} d-inline-block" wire:loading.delay.longest wire:loading.class="d-none"></i>

    <div class="spinner-border spinner-border-sm d-none" role="status" wire:loading.delay.long wire:loading.class.remove="d-none">
        <span class="sr-only">Loading...</span>
    </div>

    <span>
        {{ $text }}
    </span>

    @if (!empty($ricon))
        <i class="{{ $ricon }} d-inline-block"></i>
    @endif
</button>

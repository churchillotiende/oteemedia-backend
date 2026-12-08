@props([
    'href' => '#',
    'title' => '',
    'type' => 'button',
    'color' => 'primary',
    'size' => 'sm',
    'text' => '',
    'outline' => '1',
    'icon' => '',
    'ricon' => ''
])

<a href="{{ $href }}" }}>
    <x-action.button text="{{ $title }}" color="{{ $color }}" size="{{ $size }}" outline="{{ $outline }}" icon="{{ $icon }}"
        ricon="{{ $ricon }}" />
</a>

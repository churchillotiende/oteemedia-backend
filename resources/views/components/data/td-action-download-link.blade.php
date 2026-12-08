@props(['href', 'icon' => 'fa-solid fa-download', 'title' => 'Download'])

<a class="dropdown-item {{ $attributes->get('class') }}" href="{{ $href }}" {{ $attributes->except('class') }} target="_blank">
    <i class="{{ $icon }} m-r-5"></i>
    {{ $title }}
</a>

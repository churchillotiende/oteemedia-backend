@props(['href', 'icon', 'title'])

<a class="dropdown-item {{ $attributes->get('class') }}" href="{{ $href }}" {{ $attributes->except('class') }}>
    <i class="{{ $icon }} m-r-5"></i>
    {{ $title }}
</a>

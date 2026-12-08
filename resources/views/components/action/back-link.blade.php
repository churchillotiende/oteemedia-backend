@props(['href', 'title' => 'Back'])

<a href="{{ $href }}" class="btn btn-outline-primary btn-sm" {{ $attributes->except('class') }}>
    <i class="fa-solid fa-chevron-left"></i> {{ $title }}
</a>

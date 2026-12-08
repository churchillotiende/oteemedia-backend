@props(['href', 'title' => 'New'])

<a href="{{ $href }}" class="btn btn-primary btn-sm" {{ $attributes->except('class') }}>
    <i class="fa-solid fa-plus"></i> {{ $title }}
</a>

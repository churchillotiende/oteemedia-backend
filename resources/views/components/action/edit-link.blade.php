@props(['href', 'title' => 'Edit'])

<a href="{{ $href }}" class="btn btn-primary btn-sm" {{ $attributes->except('class') }}>
    <i class="fa-solid fa-pencil"></i> {{ $title }}
</a>

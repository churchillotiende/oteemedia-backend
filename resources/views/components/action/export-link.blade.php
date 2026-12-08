@props(['href', 'title' => 'Download'])

<a href="{{ $href }}" class="btn btn-outline-primary btn-sm" {{ $attributes->except('class') }} target="_blank">
    <i class="fa-solid fa-file-export"></i> {{ $title }}
</a>

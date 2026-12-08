@props(['title'])

<section class="comp-section" {{ $attributes->except('class') }}>
    <h3 class="section-title">{{ $title }}</h3>
    <div>
        {{ $slot }}
    </div>
</section>

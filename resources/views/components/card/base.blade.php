@props(['header', 'imgSrc', 'footer'])

<div class="card" style="margin-bottom: 0px; margin-top: 0px;" {{ $attributes->except('class') }}>
    @if (!empty($imgSrc))
        <img src="{{ $imgSrc }}" alt="Card image" class="card-img-top">
    @endif

    @if (!empty($header))
        <div class="card-header w-full">
            <h5 class="card-title mb-0">{{ $header }}</h5>
        </div>
    @endif
    <div class="card-body">
        {{ $slot }}
    </div>

    @if (!empty($footer))
        <div class="card-footer text-muted">
            {{ $footer }}
        </div>
    @endif
</div>

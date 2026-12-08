@props(['title', 'href', 'icon', 'active' => url()->current() == $href])

<li class="{{ $active && !empty($icon) ? 'active' : '' }}">
    <a href="{{ $href }}" class="{{ $active && empty($icon) ? 'active' : '' }}">
        @if (!empty($icon))
            <i class="la {{ $icon }}"></i>
            <span>{{ $title }}</span>
        @else
            {{ $title }}
        @endif
    </a>
</li>

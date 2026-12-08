@props(['icon', 'title'])

<div x-data="{ open: false }" @click="open = !open">
    <li class="submenu">
        <a href="#" :class="{ 'subdrop': open }">
            <i class="la {{ $icon }}"></i>
            <span> {{ $title }}</span>
            <span class="menu-arrow"></span>
        </a>
        <ul :class="{ 'd-block': open }">
            {{ $slot }}
        </ul>
    </li>

</div>

@props(['sidenav'])

<div class="main-wrapper">
    <x-nav.top.demo />

    {{ $sidenav }}

    <div class="page-wrapper">
        <div class="content container-fluid">
            {{ $slot }}
        </div>
    </div>

    <x-layouts.scripts />
</div>

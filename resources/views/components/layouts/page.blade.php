@props(['sidenav'])

<div class="main-wrapper">
    @persist('top-wrapper')
        <x-nav.top.wrapper />
    @endpersist

    {{ $sidenav }}
    <div class="page-wrapper">
        <div class="content container-fluid">
            {{ $slot }}
        </div>
    </div>

    <x-layouts.scripts />
</div>

<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Reports">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Income Statement" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>

        </x-card.base>

</x-layouts.page>

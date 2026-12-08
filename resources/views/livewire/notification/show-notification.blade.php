<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Notification">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Notification" />
        </x-slot>
    </x-layouts.page-header>
    <main>
        <x-card.base>
            <h4>Notification Details</h4>
            <div class="card">
                <div class="card-header">
                    Notification
                </div>
                <div class="card-body">
                    <p>{{ $notification->data['data'] }}</p>
                    <p><strong>Received at:</strong> {{ $notification->created_at }}</p>
                </div>
            </div>
        </x-card.base>
    </main>

</x-layouts.page>

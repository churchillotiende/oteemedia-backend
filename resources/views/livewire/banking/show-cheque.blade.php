<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $cheque?->title }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="cheque" href="{{ route('cheques.list') }}" />
            <x-nav.crumbs.active title="View" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('cheques.list') }}" />
            @can('policies.update')
                <x-action.edit-link href="{{ route('cheque.edit', $cheque->id) }}" />
            @endcan
        </x-slot>
    </x-layouts.page-header>

    <main class="row gap-1">
        <x-card.base>
            <h4>Base Data</h4>
            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Name
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {{ $cheque->title }}
                </div>
            </div>

            <div class="row g-2">
                <div class="col-2 col-md-1 py-2">
                    Description
                </div>
                <div class="col-10 col-md-11 border-bottom py-2">
                    {!! $cheque->description !!}
                </div>
            </div>
        </x-card.base>

        @if ($mediables)
            @foreach ($mediables as $mediable)
                <div class="row g-2">
                    <object style="width: 100%; height: 90vh" type="application/pdf" data="{{ \Storage::url($mediable->media?->path) }}"></object>
                </div>
            @endforeach
        @endif

    </main>
</x-layouts.page>

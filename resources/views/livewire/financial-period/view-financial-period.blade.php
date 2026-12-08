<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Financial Period">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Financial Period" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('financial-periods.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <h4>Financial Period Details</h4>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Name
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $financialPeriod->name }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Start
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $financialPeriod->start }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        End
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $financialPeriod->end }}
                    </div>
                </div>
            </div>
        </div>
    </x-card.base>
    <br>
    @if ($financialPeriod->notes)
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Notes
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $financialPeriod->notes }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
    @endif
    <br>
</x-layouts.page>

<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Grants">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Grant" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('grants.index') }}" />

        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <h4>Grant Details</h4>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Grant Number
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $grant->reference_number }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Donor
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $grant->donor->name }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Amount
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ numberFormat($grant->amount) }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Bank Account
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $grant->bankAccount->account_name }} -- {{ $grant->bankAccount->account_number }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Ledger Account
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $grant->account->name }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Date
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $grant->date }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Project
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $grant->project?->name }}
                    </div>
                </div>

            </div>
        </div>
    </x-card.base>
    <br>

    @if ($grant->notes)
        <x-card.base>
            <div class="row">
                <div class="col-4 col-md-4 py-2">
                    Notes
                </div>
                <div class="col-8 col-md-8 py-2">
                    {{ $grant->notes }}
                </div>
            </div>
        </x-card.base>
    @endif
</x-layouts.page>

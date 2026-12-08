<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Withholding Certificate">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Withholding Certificate" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('withholding-certificates.index') }}" />
            {{-- <x-action.button text="Make Payment" icon="fa-solid fa-dollar" data-bs-toggle="modal"
                data-bs-target="#payPurchaseOrder" /> --}}
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printWithholdingCertificate({{ $withholdingCertificate->id }})" />
            <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" wire:click="sendWithholdingCertificate({{ $withholdingCertificate->id }})" />

        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <h4>Details</h4>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Withholding Certificate Number
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $withholdingCertificate->reference_number }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Withholding Certificate Serial Number
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $withholdingCertificate->certificate_serial_no }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Client
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $withholdingCertificate->client->name }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Date
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $withholdingCertificate->certificate_date }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Invoice
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $withholdingCertificate->invoice->reference_number }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Payment Date
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $withholdingCertificate->payment_date }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Amount Withheld
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $withholdingCertificate->amount_withheld }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Withholding Certificate Type
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $withholdingCertificate->withholding_certificate }}
                    </div>
                </div>

            </div>
        </div>
    </x-card.base>

    <br>
    @if ($withholdingCertificate->notes)
        <x-card.base>
            <div class="row">
                <div class="col-4 col-md-4 py-2">
                    Notes
                </div>
                <div class="col-8 col-md-8 py-2">
                    {{ $withholdingCertificate->notes }}
                </div>
            </div>
        </x-card.base>
    @endif
</x-layouts.page>

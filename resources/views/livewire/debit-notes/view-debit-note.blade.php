<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Debit Note">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Debit Note" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('debit-notes.index') }}" />

            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printDebitNote({{ $debitNote->id }})" />
            {{-- <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" data-bs-toggle="modal"
                data-bs-target="#sendEmailModal" /> --}}

        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <h4>Debit Note Details</h4>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Debit Note Number
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->reference_number }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Supplier
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->supplier->name }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Invoice
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->invoice->reference_number }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Date
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->date }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Tax
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->tax }}%
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Tax Type
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->tax_type }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Amount
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->amount }}
                    </div>
                </div>

                {{-- <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Sub Total
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->amount }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Tax
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->total_tax }}
                    </div>
                </div> --}}
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Grand Total
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $debitNote->total }}
                    </div>
                </div>

            </div>
        </div>
    </x-card.base>
    <br>

    @if ($debitNote->notes)
        <x-card.base>
            <div class="row">
                <div class="col-4 col-md-4 py-2">
                    Notes
                </div>
                <div class="col-8 col-md-8 py-2">
                    {{ $debitNote->notes }}
                </div>
            </div>
        </x-card.base>
    @endif
    <x-layouts.modal id="sendEmailModal" title="Send Proposal via Mail" size="lg">
        <form class="row g-2" wire:submit.prevent="sendDebitNote">
            {{-- @foreach ($emails as $key => $email)
                <div class="col-12" key="key">
                    <x-form.input label="Email*" type="email" placeholder="Email Address"
                        wire:model="emails.{{ $key }}" name="emails.{{ $key }}" />
                </div>
            @endforeach --}}
            <x-form.input label="Email" type="email" wire:model="client_email" disabled />
            {{-- <div class="col-12">
                <x-action.button outline="1" text="Add Email" icon="fa-solid fa-plus" wire:click="addEmail" />
            </div> --}}

            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Send" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>

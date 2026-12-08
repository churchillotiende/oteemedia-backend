<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Credit Note">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Credit Note" />
        </x-slot>
        <x-slot:actions>

            <x-action.back-link href="{{ route('credit-notes.index') }}" />

            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printCreditNote({{ $creditNote->id }})" />

        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <h4>Details</h4>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Credit Note Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->reference_number }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Client
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->client->name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Invoice
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->invoice?->reference_number }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax (%)
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->tax_rate ? $creditNote->tax_rate : 'N/A' }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax Type
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->tax_type ? $creditNote->tax_type : 'N/A' }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->amount }}
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Sub Total
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->subtotal }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->tax }}
                        </div>
                    </div> --}}
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Total
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $creditNote->total }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
        <br>
        {{-- <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Title
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->reference_number }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
        <br>
        <x-card.base>
            <h4>Invoice Items</h4>
            <div class="row">
                <div class="col-md-1">
                    #
                </div>
                <div class="col-md-3">
                    Item
                </div>
                <div class="col-md-2">
                    Quantity
                </div>
                <div class="col-md-3">
                    Unit Price
                </div>
                <div class="col-md-3">
                    Sub Total
                </div>
            </div>
            @forelse ($fields as $item)
                <div class="row">
                    <div class="col-md-1">
                        {{ $loop->iteration }}
                    </div>
                    <div class="col-md-3">
                        {{ $item['item'] }}
                    </div>
                    <div class="col-md-2">
                        {{ $item['quantity'] }}
                    </div>
                    <div class="col-md-3">
                        {{ $item['rate'] }}
                    </div>
                    <div class="col-md-3">
                        {{ $item['amount'] }}
                    </div>
                </div>
            @empty
                <div class="row">
                    No items were found
                </div>
            @endforelse

        </x-card.base>
        <x-card.base>
            <h4>Payment Details</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Terms
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->terms }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Bank
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->bankAccount->bank }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Account Name
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->bankAccount->account_name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Account Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->bankAccount->account_number }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Sub Total
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->subtotal }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->tax_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Total Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->total }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base> --}}
    </main>

    <x-layouts.modal id="payInvoice" title="Add Payment for Invoice" size="lg">
        <form class="" wire:submit.prevent="payInvoice">
            <div class="row">
                <div class="col-md-12">
                    <x-form.input label="Invoice Id" wire:model="invoiceId" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.input type="number" label="Amount" wire:model="amount" required />

                </div>
                <div class="col-md-6">
                    <x-form.input type="date" label="Date" wire:model="payment_date" required />
                </div>
            </div>
            <br>
            {{-- @foreach (['CASH', 'MPESA', 'CHEQUE', 'BANK TRANSFER'] as $key => $email)
            <div class="col-12" key="key">
                <x-form.input label="Email*" type="email" placeholder="Email Address"
                    wire:model="emails.{{ $key }}" name="emails.{{ $key }}" />
            </div>
        @endforeach --}}
            <div class="row">
                <x-form.select label="Payment Method" wire:model="payment_method">

                    <option value="">Select payment method</option>
                    <option value="cash">CASH</option>
                    <option value="mpesa">MPESA</option>
                    <option value="cheque">CHEQUE</option>
                    <option value="bank-transfer">BANK TRANSFER</option>
                    <option value="other">OTHER</option>
                </x-form.select>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.input label="Receipt Number" wire:model="receipt_no" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" />
                </div>
            </div>

            <br>

            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Pay" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>

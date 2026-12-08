<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Debit Note">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Debit Note" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('debit-notes.index') }}" title="List Debit Notes" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.select label="Client" wire:model.live="client_id" required>
                                    <option value="">Select Client</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-4">
                                <x-form.input type="date" label="Date" wire:model="date" />
                            </div>
                            <div class="col-md-4">
                                <x-form.select label="Tax Type" wire:model="tax_type">
                                    <option value="exclusive">EXCLUSIVE</option>
                                    <option value="inclusive">INCLUSIVE</option>
                                </x-form.select>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.select label="Invoice" wire:model="invoice_id" required>
                                    <option value="">Select Invoice</option>
                                    @foreach ($invoices as $invoice)
                                        <option value="{{ $invoice->id }}">{{ $invoice->reference_number }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-4">
                                <x-form.select label="Tax" wire:model="tax">
                                    @foreach ($taxes as $tax)
                                        <option value="{{ $tax->tax }}">{{ $tax->tax }} %</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-4">
                                <x-form.input type="number" label="Amount" placeholder="0.00" wire:model="amount" />
                            </div>
                        </div>
                        <br>
                        {{-- <div class="row">
                    <div class="col-md-4">
                        <x-form.input label="CU Invoice Number" placeholder="1234" wire:model="cu_invoice_number" />
                    </div>
                </div> --}}
                        {{-- <br> --}}
                        <div class="row">
                            <div class="col-md-12">
                                <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" />
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div style="padding-top: 10px;">
                                <x-action.button text="Submit" type="submit" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </x-card.base>
    </main>
</x-layouts.page>

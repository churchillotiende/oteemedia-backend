<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Withholding Certificates">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Withholding Certificate" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('withholding-certificates.index') }}" title="List Withholding Certificates" />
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
                                <x-form.select label="Invoice" wire:model="invoice_id" required>
                                    <option value="">Select Invoice</option>
                                    @foreach ($invoices as $invoice)
                                        <option value="{{ $invoice->id }}">{{ $invoice->reference_number }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>

                            <div class="col-md-4">
                                <x-form.input type="date" label="Certificate Date" wire:model="certificate_date" />
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.input type="number" label="Amount Withheld" placeholder="0.00" wire:model="amount_withheld" />
                            </div>
                            <div class="col-md-4">
                                <x-form.input label="Certificate Serial No." placeholder="" wire:model="certificate_serial_no" />
                            </div>
                            <div class="col-md-4">
                                <x-form.input type="date" label="Payment/Transaction Date" placeholder="" wire:model="payment_date" />
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.select label="Withholding Certificate" wire:model="withholding_certificate">
                                    <option value="VAT">VAT</option>
                                    <option value="TAX">TAX</option>
                                </x-form.select>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" />
                            </div>
                        </div>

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

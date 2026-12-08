<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $withholdingCertificate?->reference_number ?? 'Create Withholding Certificates' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Withholding Certificates" href="{{ route('withholding-certificates.index') }}" />

            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('withholding-certificates.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.select label="Client" wire:model.live="client_id" name="client_id">
                                <option value="">Select Client</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Invoice" wire:model="invoice_id" name="invoice_id">
                                <option value="">Select Invoice</option>
                                @foreach ($invoices as $invoice)
                                    <option value="{{ $invoice->id }}">{{ $invoice->reference_number }}</option>
                                @endforeach
                            </x-form.select>
                        </div>

                        <div class="col-md-4">
                            <x-form.input type="date" label="Certificate Date" wire:model="certificate_date" name="certificate_date" />
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.input type="number" label="Amount Withheld" placeholder="0.00" wire:model="amount_withheld" name="amount_withheld" />
                        </div>
                        <div class="col-md-4">
                            <x-form.input label="Certificate Serial No." placeholder="" wire:model="certificate_serial_no" name="certificate_serial_no" />
                        </div>
                        <div class="col-md-4">
                            <x-form.input type="date" label="Payment/Transaction Date" placeholder="" wire:model="payment_date" name="payment_date" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.select label="Withholding Certificate" wire:model="withholding_certificate" name="withholding_certificate">

                                <option value="">Select Option</option>
                                <option value="VAT">VAT</option>
                                <option value="TAX">TAX</option>
                            </x-form.select>
                        </div>
                        {{-- <div class="col-md-4">
                            <x-form.select label="Recognise on Account" wire:model="account_id" name="account_id">
                                <option value="">Select Account</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div> --}}
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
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
</x-layouts.page>

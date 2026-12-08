<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $creditNote?->reference_number ?? 'Create Credit Note' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Credit Notes" href="{{ route('credit-notes.index') }}" />

            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('credit-notes.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.select label="Client" wire:model.live.debounce.750ms="client_id" name="client_id">
                                <option value="">Select Client</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.input type="date" label="Date" wire:model="date" name="date" />
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Invoice" wire:model.live.debounce.750ms="invoice_id" name="invoice_id">
                                <option value="">Select Invoice</option>
                                @foreach ($invoices as $invoice)
                                    <option value="{{ $invoice->id }}">{{ $invoice->reference_number }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.select label="Tax Type" wire:model="tax_type" name="tax_type">
                                <option value="">Select Tax Type</option>
                                <option value="EXCLUSIVE">EXCLUSIVE</option>
                                <option value="INCLUSIVE">INCLUSIVE</option>
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Tax" wire:model="tax_rate" name="tax_rate">
                                <option value="">Select Tax</option>
                                @foreach ($taxes as $tax)
                                    <option value="{{ $tax->tax }}">{{ $tax->name }} - {{ $tax->tax }} %
                                    </option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.input type=number label="Amount" placeholder="0.00" wire:model="amount" name="amount" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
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
</x-layouts.page>

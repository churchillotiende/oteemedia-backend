<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $debitNote?->reference_number ?? 'Create Debit Note' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Debit Notes" href="{{ route('debit-notes.index') }}" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('debit-notes.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.select label="Supplier" wire:model.live.debounce.750ms="supplier_id" name="supplier_id">
                                <option value="-1" disabled>Select Supplier</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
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
                                <option value="">Select Option</option>
                                <option value="exclusive">EXCLUSIVE</option>
                                <option value="inclusive">INCLUSIVE</option>
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Tax" wire:model="tax" name="tax">
                                <option value="">Select Option</option>

                                @foreach ($taxes as $tax)
                                    <option value="{{ $tax->tax }}">{{ $tax->tax }} %</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.input type="number" label="Amount" placeholder="0.00" wire:model="amount" name="amount" step=0.01 />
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

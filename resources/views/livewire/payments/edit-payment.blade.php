<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Payments">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Payments" />
        </x-slot>
        <x-slot:actions>
            {{-- <x-action.create-link href="{{ route('payments.index') }}" title="List Payments" /> --}}
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.select label="Payable Type" wire:model.live="payable_type" name="payable_type" diaabled>
                                <option value="invoices">Invoice</option>
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Invoice" wire:model="payable_id" name="payable_id" diaabled>
                                <option value="{{ $payment->invoice[0]->id }}">
                                    {{ $payment->invoice[0]->reference_number }}
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.input type="date" label="Payment Date" placeholder="" wire:model="payment_date" name="payment_date" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <x-form.input type="number" label="Amount" placeholder="0.00" wire:model="amount" name="amount" />
                        </div>
                        <div class="col-md-4">
                        </div>
                        <div class="col-md-4">
                            <x-form.input label="Receipt Number" placeholder="RECEIPT NUMBER" wire:model="receipt_no" name="receipt_no" />
                        </div>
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

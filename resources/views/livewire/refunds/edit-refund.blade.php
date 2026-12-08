<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $refund?->reference_number ?? 'Refund' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Refunds" href="{{ route('refunds.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('refunds.index') }}" />
        </x-slot>
    </x-layouts.page-header>
    <main>
        <x-card.base>

            <div class="row">
                <div class="col-md-12">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select label="Source" wire:model.live.debounce.750ms="source_id" name="source_id">
                                    <option value="" disabled>Select Source</option>
                                    <option value="invoice">
                                        Invoice
                                    </option>
                                    <option value="expense">
                                        Expense
                                    </option>
                                </x-form.select>
                            </div>

                            @if ($source_id == 'invoice')

                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <x-form.select label="Select Invoice" wire:model.live.debounce.750ms="invoice_id" name="invoice_id">
                                            <option value="">Select Invoice</option>
                                            @foreach ($invoices as $invoice)
                                                <option value="{{ $invoice->id }}">{{ $invoice->reference_number }}
                                                </option>
                                            @endforeach
                                        </x-form.select>
                                    </div>
                                </div>
                            @else
                                <div class="col-md-6">
                                    <x-form.select label="Select Expense" wire:model.live.debounce.750ms="expense_id" name="expense_id">
                                        <option value="">Select Expense</option>
                                        @foreach ($expenses as $expense)
                                            <option value="{{ $expense->id }}">{{ $expense->reference_number }}
                                            </option>
                                        @endforeach
                                    </x-form.select>
                                </div>

                            @endif

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input type="number" label="amount" placeholder="0.00" wire:model="amount" step="0.01" name="amount" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input type="number" label="amount to be Refunded" placeholder="0.00" wire:model="amount_to_be_refunded" step="0.01"
                                    name="amount_to_be_refunded" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input type="date" label="Date" wire:model="date" name="date" />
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
    </main>
</x-layouts.page>

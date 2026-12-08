<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $purchaseOrder?->reference_no ?? 'Create Purchase Order' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" href="{{ route('purchase-orders.index') }}" />
            <x-nav.crumbs.active title="Purchase Orders" />

            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('purchase-orders.index') }}" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Supplier" wire:model.live.debounce.750ms="supplier_id" name="supplier_id">
                                <option value="">Select Supplier</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-3">
                            <x-form.input type="date" label="Order Date" wire:model="order_date" name="order_date" min="{{ date('Y-m-d') }}" />
                        </div>
                        <div class="col-md-3">
                            <x-form.input type="date" label="Due Date" wire:model="due_date" name="due_date" min="{{ date('Y-m-d') }}" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-3">
                            <x-form.select label="Tax" wire:model.live.debounce.750ms="tax" name="tax" :disabled="!$tax_active">
                                <option value="">Select Tax</option>
                                @foreach ($taxes as $tax)
                                    <option value="{{ $tax->tax }}">{{ $tax->tax }} %</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-4">
                            <x-form.select label="Tax Type" wire:model.live.debounce.750ms="tax_type" name="tax_type" :disabled="!$tax_active">
                                <option value="">Select Tax Type</option>
                                <option value="EXCLUSIVE">EXCLUSIVE</option>
                                <option value="INCLUSIVE">INCLUSIVE</option>
                            </x-form.select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
                        </div>
                    </div>
                    <br>
                    <x-card.base>
                        <h4>Purchase Order Items</h4>
                        @foreach ($fields as $field)
                            <div class="d-flex col-12 align-items-end mb-2" wire:key="{{ $field['id'] ?? $field['uuid'] }}">
                                <div class="px-2">
                                    <x-action.button outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                                </div>
                                <div class="row g-2 flex-grow-1">
                                    <div class="col-12 col-md-3">
                                        <x-form.input label="Item*" placeholder="Item" wire:model="fields.{{ $loop->index }}.item" name="fields.{{ $loop->index }}.item" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Quantity*" wire:model.live.debounce.750ms="fields.{{ $loop->index }}.quantity"
                                            name="fields.{{ $loop->index }}.quantity" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Unit Price*" wire:model.live.debounce.750ms="fields.{{ $loop->index }}.rate"
                                            name="fields.{{ $loop->index }}.rate" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Amount*" wire:model="fields.{{ $loop->index }}.amount" name="fields.{{ $loop->index }}.amount"
                                            disabled />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-center mt-2">
                            <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                        </div>
                    </x-card.base>

                    <div class="row py-4"></div>
                    <x-card.base>
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.input type="number" label="Sub Total" wire:model="subtotal" disabled />
                            </div>
                            <div class="col-md-4">
                                <x-form.input type="number" label="Tax" wire:model="tax_amount" disabled />
                            </div>
                            <div class="col-md-4">
                                <x-form.input type="number" label="Grand Total" wire:model="total_amount" disabled />
                            </div>
                        </div>
                    </x-card.base>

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

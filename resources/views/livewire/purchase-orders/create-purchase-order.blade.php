<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Purchase Order">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Purchase Order" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('purchase-orders.index') }}" title="List Purchase Orders" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select label="Supplier" wire:model="supplier_id" required>
                                    <option value="">Select Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-3">
                                <x-form.input type="date" label="Order Date" wire:model="order_date" />
                                {{-- {{ dd($order_date) }} --}}
                            </div>
                            <div class="col-md-3">
                                <x-form.input type="date" label="Due Date" wire:model="due_date" />
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-3">
                                <x-form.select label="Tax" wire:model.live.debounce.750ms.prevent="tax">
                                    <option value="">Select Tax</option>
                                    @foreach ($taxes as $tax)
                                        <option value="{{ $tax->tax }}">{{ $tax->name }} - {{ $tax->tax }} %
                                        </option>
                                    @endforeach
                                </x-form.select>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" />
                            </div>
                        </div>
                        <br>
                        <x-card.base>
                            <h4>Purchase Order Items</h4>
                            @foreach ($fields as $k => $field)
                                <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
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
                                <br>
                            @endforeach
                            {{-- @foreach ($fields as $k => $field)
                                <div class="d-flex col-12 align-items-end"
                                    wire:key="{{ $field['id'] ?? $field['uuid'] }}">
                                    <div class="px-2">
                                        <x-action.button outline="1" wire:click="removeField({{ $loop->index }})"
                                            icon="fa-solid fa-trash" color="danger" size="sm" />
                                    </div>
                                    <div class="row g-2 flex-grow-1">
                                        <div class="col-12 col-md-3">
                                            <x-form.input label="Item*" placeholder="Item"
                                                wire:model="fields.{{ $loop->index }}.item"
                                                name="fields.{{ $loop->index }}.item" />
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <x-form.input type="number" label="Quantity*"
                                                wire:model.live.debounce.750ms="fields.{{ $loop->index }}.quantity"
                                                name="fields.{{ $loop->index }}.quantity" />
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <x-form.input type="number" label="Unit Price*"
                                                wire:model.live.debounce.750ms="fields.{{ $loop->index }}.rate"
                                                name="fields.{{ $loop->index }}.rate" />
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <x-form.input type="number" label="Amount*"
                                                wire:model="fields.{{ $loop->index }}.amount"
                                                name="fields.{{ $loop->index }}.amount" disabled />
                                        </div>
                                    </div>
                                </div>
                                <br>
                            @endforeach --}}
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
    </main>
</x-layouts.page>

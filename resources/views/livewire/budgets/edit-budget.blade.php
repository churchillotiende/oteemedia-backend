<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $budget?->reference_number ?? 'Create Budget' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Budgets" href="{{ route('budgets.index') }}" />

            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('budgets.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Department" wire:model="department_id" name="department_id">
                                <option value="">Select Department</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" label="Date" wire:model="date" name="date" min="{{ date('Y-m-d') }}" />
                        </div>
                    </div>

                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Notes" placeholder="Notes" wire:model="notes" name="notes" />
                        </div>
                    </div>

                    <br>
                    <x-card.base>
                        <h4>Budget Breakdown</h4>
                        @foreach ($fields as $k => $field)
                            {{-- <div class="d-flex col-12 align-items-end" wire:key="{{ $field['id'] ?? $field['uuid'] }}"> --}}
                            <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                                <div class="px-2">
                                    <x-action.button outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                                </div>
                                <div class="row g-2 flex-grow-1">
                                    <div class="col-12 col-md-6">
                                        <x-form.input label="Item" wire:model="fields.{{ $loop->index }}.item" name="fields.{{ $loop->index }}.item" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Quantity" wire:model.live.debounce.750ms="fields.{{ $loop->index }}.quantity"
                                            name="fields.{{ $loop->index }}.quantity" />
                                    </div>

                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Unit Price" placeholder="Unit Price"
                                            wire:model.live.debounce.750ms="fields.{{ $loop->index }}.unit_price" name="fields.{{ $loop->index }}.unit_price" />
                                    </div>
                                    {{-- <div class="col-12 col-md-2">
                                        <x-form.input type="number" label="Sub Total" placeholder="Sub Total"
                                            wire:model="fields.{{ $loop->index }}.sub_total"
                                            name="fields.{{ $loop->index }}.sub_total" disabled />
                                    </div> --}}
                                </div>
                            </div>
                            <br>
                        @endforeach
                        <div class="d-flex justify-content-center mt-2">
                            <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                        </div>
                    </x-card.base>
                    <div class="row py-4"></div>
                    {{-- <x-card.base>
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.input type="number" label="Amount" wire:model="amount" name="amount"
                                    disabled />
                            </div>

                        </div>
                    </x-card.base> --}}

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

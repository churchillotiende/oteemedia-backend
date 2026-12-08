<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $budget?->referenceable?->title }} Budget">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="{{ $budget?->referenceable?->title }}" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ urldecode($prev_url) }}" />
        </x-slot>
    </x-layouts.page-header>

    <form class="row gap-1" wire:submit.prevent="submit">

        @foreach ($items as $idx => $item)
            <x-card.base key="{{ $item['uuid'] }}">
                <div class="d-flex col-12 align-items-end gap-2">
                    <x-action.button outline="1" wire:click="removeItem({{ $idx }})" icon="fa-solid fa-xmark" color="danger" size="sm" />
                    <section class="row g-2 flex-grow-1">
                        <div class="col-12 col-md-3">
                            <x-form.input label="Item*" placeholder="Item" wire:model="items.{{ $idx }}.name" name="items.{{ $idx }}.name" />
                        </div>
                        <div class="col-12 col-md-2">
                            <x-form.select label="Tax Type" placeholder="Tax Type" wire:model.live.debounce.750ms="items.{{ $idx }}.tax_id"
                                name="items.{{ $idx }}.tax_id">
                                <option value="" selected disabled>--Select Tax Type</option>
                                @foreach ($this->taxes as $tax)
                                    <option value="{{ $tax->id }}" wire:key="{{ $tax->id }}">
                                        {{ $tax->name }} - {{ $tax->tax }}%
                                    </option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-12 col-md-2">
                            <x-form.select label="Tax Method" placeholder="Tax Method" wire:model.live.debounce.750ms="items.{{ $idx }}.tax_method"
                                name="items.{{ $idx }}.tax_method">
                                <option value="" selected disabled>--Select Tax Method</option>
                                <option value="inclusive">Inclusive</option>
                                <option value="exclusive">Exclusive</option>
                            </x-form.select>
                        </div>
                        <div class="col-12 col-md-1">
                            <x-form.input label="Quantity*" placeholder="Quantity" type="number" wire:model.live.debounce.750ms="items.{{ $idx }}.quantity"
                                name="items.{{ $idx }}.quantity" step="0.01" />
                        </div>

                        <div class="col-12 col-md-2">
                            <x-form.input label="Unit Price*" placeholder="Unit Price" type="number" wire:model.live.debounce.750ms="items.{{ $idx }}.unit_price"
                                name="items.{{ $idx }}.unit_price" step="0.01" />
                        </div>
                        <div class="col-12 col-md-2">
                            <x-form.input label="Total" placeholder="Total" disabled wire:model.live.debounce.750ms="items.{{ $idx }}.total"
                                name="items.{{ $idx }}.total_str" />
                        </div>
                    </section>
                </div>
            </x-card.base>
        @endforeach

        <div class="d-flex justify-content-center my-2">
            <x-action.button text="Add Item" outline="1" wire:click="addItem" icon="fa-solid fa-plus" size="sm" />
        </div>

        <x-card.base>
            <div class="row g-2">
                <div class="d-flex col-12 align-items-end justify-content-end gap-2">
                    <div class="col-12 col-md-2">
                        <x-form.input label="Gross Total" disabled value="{{ $gross_total }}" />
                    </div>
                </div>
                <div class="d-flex col-12 align-items-end justify-content-end gap-2">
                    <div class="col-12 col-md-2">
                        <x-form.input label="Tax Amount" disabled value="{{ $tax_total }}" />
                    </div>
                </div>
                <div class="d-flex col-12 align-items-end justify-content-end gap-2">
                    <div class="col-12 col-md-2">
                        <x-form.input label="Net Total" disabled value="{{ $net_total }}" />
                    </div>
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <div class="row g-2">
                <div class="col-12">
                    <x-form.textarea label="Notes" placeholder="Notes" wire:model="notes" name="notes" />
                </div>

            </div>
        </x-card.base>

        <x-card.base>
            <x-action.button text="Save" type="submit" />
        </x-card.base>
    </form>
</x-layouts.page>

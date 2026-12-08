<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Edit Asset">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Asset List" href="{{ route('asset.list') }}" />
            <x-nav.crumbs.active title="Edit Asset" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('asset.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit">
        <div class="row">
            <div class="row">
                <div class="col-md-6">
                    <x-form.input label="Asset name" placeholder="name" wire:model="name" />
                </div>

                <div class="col-md-6">
                    <x-form.input label="Model Number" placeholder="Model Number" wire:model="model" />
                </div>

            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-4">
                    <x-form.input label="Purchase Date" wire:model="purchase_date" type="date" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Warranty Duration (months)" type="number" placeholder="Warranty duration" wire:model="warrenty_duration" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Purchase Amount" type="number" placeholder="purchase amount" wire:model="purchase_amount" />
                </div>

            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-12">
                    <x-form.textarea label="Description" placeholder="description" wire:model="description" />
                </div>
            </div>
            <div class="row" style="padding-top: 20px;">
                <div class="col-md-4">
                    <x-form.input label="Current Date" wire:model="current_date" type="date" />
                </div>

                <div class="col-md-4">
                    <x-form.input label="Current Amount" type="number" placeholder="current amount" wire:model="current_amount" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Depreciation Rate" type="number" placeholder="Depreciation rate in percentage" wire:model="depreciation_rate" />
                    @error('depreciation_rate')
                        <span class="text-danger text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">
                <div class="col-md-4">
                    <x-form.select label="Status" wire:model="status">
                        <x-slot:slot>
                            <option>-- Select Status --</option>
                            <option value="New">New</option>
                            <option value="Pending">Pending</option>
                            <option value="Returned">Returned</option>
                        </x-slot>
                    </x-form.select>
                </div>

                <div class="col-md-4">
                    <x-form.select label="Account Type" wire:model="account_type">
                        <x-slot:slot>
                            <option>-- Select Account Type --</option>
                            @foreach ($account_types as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>

                <div class="col-md-4">
                    <x-form.select label="Account" wire:model="account">
                        <x-slot:slot>
                            <option>-- Select Account --</option>
                            @foreach ($accounts as $value)
                                <option value="{{ $value->id }}">N{{ $value->name }}</option>
                            @endforeach

                        </x-slot>
                    </x-form.select>
                </div>
            </div>

            <div class="row" style="padding-top: 20px;">

            </div>

            <div style="padding-top: 20px;">
                <x-action.button text="Submit" type="submit" />
            </div>
        </div>
    </form>

</x-layouts.page>

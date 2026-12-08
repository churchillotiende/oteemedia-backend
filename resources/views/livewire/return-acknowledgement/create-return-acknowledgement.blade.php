<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Return Acknowledgement">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Create Return Acknowledgement" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('return-acknowledgement.index') }}" title="List Return Acknowledgement" />
        </x-slot>
    </x-layouts.page-header>

    <div class="row">
        <div class="col-md-12">
            <form wire:submit.prevent="submit">
                <div class="row">
                    <div class="col-md-6">
                        <x-form.select label="Account Type" wire:model="account_type_id" required>
                            <option value="Equity">Equity</option>
                            <option value="Liability">Liability</option>
                            <option value="Income">Income</option>
                            <option value="Assets">Assets</option>
                            <option value="Grants">Grants</option>
                        </x-form.select>
                    </div>
                    <div class="col-md-6">
                        <x-form.input label="Account Number" placeholder="Account Number" wire:model="name" required />
                    </div>

                </div>

                <br>
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input label="Account Name" placeholder="Account Name" wire:model="account_name" required />
                    </div>
                    <div class="col-md-6">
                        <x-form.select label="Account can be used in manual journal" wire:model="is_manual_journal">
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </x-form.select>
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input label="Opening Balance" placeholder="0.00" wire:model="opening_balance" />
                    </div>
                    <div class="col-md-6">
                        <x-form.input type="date" label="Opening Balance Date" placeholder="Account Name" wire:model="account_name" required />
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-6">
                        <x-form.select label="Is Sub Category?" wire:model="is_sub_category" required>
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </x-form.select>
                    </div>
                    <div class="col-md-6">
                        <x-form.select label="Account Category" wire:model="category_id" required>
                            <option value="Equity">Equity</option>
                            <option value="Liability">Liability</option>
                            <option value="Income">Income</option>
                            <option value="Assets">Assets</option>
                            <option value="Grants">Grants</option>
                        </x-form.select>
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-12">
                        <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" />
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
</x-layouts.page>

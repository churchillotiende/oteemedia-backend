<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $bill?->name ?? 'Create Bill' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Bills" href="{{ route('bills.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('bills.index') }}" title="List Bills" />
        </x-slot>
    </x-layouts.page-header>
    <main>
        <x-card.base>

            <div class="row">
                <div class="col-md-12">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-3">
                                <x-form.select label="Parent Document" wire:model="document">
                                    <option value="goods_receive_note">Goods Receive Note</option>
                                </x-form.select>
                            </div>
                            <div class="col-md-3">
                                <x-form.select label="Reference Type" wire:model="reference_type">
                                    <option value="invoice">Invoice</option>
                                    <option value="receipt">Receipt</option>
                                    <option value="voucher">Voucher</option>
                                </x-form.select>
                            </div>
                            <div class="col-md-3">
                                <x-form.input label="Reference Number" placeholder="Document Reference No" wire:model="document_reference_number" required />
                            </div>
                            <div class="col-md-3">
                                <x-form.input type="date" label="Date" wire:model="date" required />
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input label="Phone Number" placeholder="Phone Number" wire:model="phone_number" required />
                            </div>
                            <div class="col-md-6">
                                <x-form.input type=email label="Email" placeholder="Email" wire:model="email" required />
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select label="Country" wire:model="country_id">
                                    <option value="">Select Country</option>
                                    {{-- @foreach ($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach --}}
                                </x-form.select>
                            </div>
                            <div class="col-md-6">
                                <x-form.input label="Address" placeholder="Address" wire:model="address" />
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input label="TAX ID" placeholder="TAX ID" wire:model="tax_id" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select label="Is Tax Exempted?" wire:model="is_tax_exempted">
                                    <option value="0">NO</option>
                                    <option value="1">YES</option>
                                </x-form.select>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input type="number" label="Opening Balance" placeholder="0.00" wire:model="opening_balance" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input type="date" label="Opening Balance Date" placeholder="" wire:model="opening_balance_date" />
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
        </x-card.base>
    </main>
</x-layouts.page>

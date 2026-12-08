<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $client?->name ?? 'Create Client' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Clients" href="{{ route('clients.index') }}" />

            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('clients.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input label="Name" placeholder="Name of client" wire:model="name" name="name" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Contact Person" placeholder="Name of contact person" wire:model="contact_person" name="contact_person" />
                        </div>

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input type="number" label="Phone Number" placeholder="Phone Number" wire:model="phone_number" name="phone_number" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input type=email label="Email" placeholder="Email" wire:model="email" name="email" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Country" wire:model="country_id" name="country_id">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Address" placeholder="Address" wire:model="address" name="address" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Is Tax Exempted?" wire:model="is_tax_exempted" name="is_tax_exempted">
                                <option value="">Select Option</option>
                                <option value="0">NO</option>
                                <option value="1">YES</option>
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="TAX ID" placeholder="TAX ID" wire:model="tax_id" name="tax_id" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input type="number" label="Opening Balance" placeholder="0.00" wire:model="opening_balance" name="opening_balance" step="0.01" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" label="Opening Balance Date" placeholder="" wire:model="opening_balance_date" name="opening_balance_date" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Recognise on Account" wire:model="account_id" name="account_id">
                                <option value="">Select Account</option>
                                @forelse ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @empty
                                    <option value="">No accounts were found.</option>
                                @endforelse
                            </x-form.select>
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
                            <x-action.button text="Save" type="submit" />
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-card.base>
</x-layouts.page>

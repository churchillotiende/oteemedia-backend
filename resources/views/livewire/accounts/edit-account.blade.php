<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $account?->name ?? 'Add Account' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Accounts" href="{{ route('accounts.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('accounts.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select2 id="accountTypeSelect" label="Account Type" wire:model="account_type_id" name="account_type_id">
                                <option value="">Select Account Type</option>
                                @foreach ($accountTypes as $accountType)
                                    <option value="{{ $accountType->id }}">{{ $accountType->name }}</option>
                                @endforeach
                            </x-form.select2>
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Account Code" placeholder="Account Code" wire:model="code" name="code" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.input label="Account Name" placeholder="Account Name" wire:model="name" name="name" />
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input type="number" label="Opening Balance" placeholder="0.00" wire:model="opening_balance" name="opening_balance" step="0.01" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" label="Opening Balance Date" wire:model="opening_balance_date" name="opening_balance_date" />
                        </div>
                    </div>
                    <br>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <x-form.select label="Conversion Rate" wire:model="conversion_rate_id" name="conversion_rate_id">
                                <option value="-1" disabled>Select Conversion Rate</option>
                                @foreach ($rates as $rate)
                                    <option value="{{ $rate->id }}">{{ $rate->conversion_rate }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div <div class="row">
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
            <x-card.base>
                <br>
                <h4>Import from Excel</h4>
                <form wire:submit.prevent="import">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="file" wire:model="file" accept=".xlsx,.csv">
                            @error('file')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-2">
                            <x-action.button text="Import" type="submit" />
                        </div>
                    </div>
                </form>
            </x-card.base>
        </div>
        </div>
    </x-card.base>
</x-layouts.page>

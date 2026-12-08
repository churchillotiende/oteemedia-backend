<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $accountTransfer?->name ?? 'Create an Account Transfer' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Account Transfers" href="{{ route('account-transfers.list') }}" />

            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('account-transfers.list') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <x-form.input label="Name" type="name" name="name" wire:model="name" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Date" type="date" name="date" wire:model="date" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="From Account" wire:model="fromAccount" name="fromAccount">
                                <option value="">From Account</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.select label="To Account" wire:model="toAccount" name="toAccount">
                                <option value="">Select Account</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Conversion Rate" placeholder="Conversion Rate" wire:model="conversion_rate_id" name="conversion_rate_id" type="number">
                                <option value="">--Select Conversion Rate--</option>
                                @foreach ($conversionRates as $conversionRate)
                                    <option value="{{ $conversionRate->id }}">{{ $conversionRate->conversion_rate }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Amount Transfered" placeholder="Amount Transfered" wire:model.live.debounce.750ms="amount" name="amount" />
                        </div>
                    </div>

                    <br>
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

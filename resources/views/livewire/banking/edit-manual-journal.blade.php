<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $manualJournal?->name ?? 'Create a Manual Journal' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Journal Entries" href="{{ route('transactions') }}" />

            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('transactions') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <x-form.input label="Date" type="date" name="date" wire:model="date" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Bank Account" wire:model="bank_account_id" name="bank_account_id">
                                <option value="-1">--Select Bank Account--</option>
                                @foreach ($bankAccounts as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->account_name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.select label="Account" wire:model="account_id" name="account_id">
                                <option value="-1" disabled>--Select Account--</option>
                                @foreach ($chartOfAccounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Debit/Credit" placeholder="Debit\Credit" wire:model.live="debit_or_credit" name="debit_or_credit">
                                <option value="-1">--As Debit or Credit--</option>
                                <option value="debit">Debit</option>
                                <option value="credit">Credit</option>
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Amount" placeholder="Amount" wire:model.live.debounce.750ms="amount" name="amount" />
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

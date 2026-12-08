<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $accountCharge?->reference_number ?? 'Add Account Charges' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Account Charges" href="{{ route('account-charges.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('account-charges.index') }}" />
        </x-slot>
    </x-layouts.page-header>
    <main>
        <x-card.base>

            <div class="row">
                <div class="col-md-12">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.select2 id="accountSelect" label="Bank Account" wire:model="bank_account_id" name="bank_account_id">
                                    <option value="">Select Bank Account</option>
                                    @foreach ($bankAccounts as $bankAccount)
                                        <option value="{{ $bankAccount->id }}">{{ $bankAccount->name }} </option>
                                    @endforeach
                                </x-form.select2>
                            </div>
                            <div class="col-md-4">
                                <x-form.select2 id="accountSelect" label="Recognise on" wire:model="account_id" name="account_id">
                                    <option value="-1" disabled>Recognise on</option>
                                    @foreach ($accounts as $account)
                                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                                    @endforeach
                                </x-form.select2>
                            </div>
                            <div class="col-md-4">
                                <x-form.select2 id="accountSelect" label="Payment Mode" wire:model="payment_mode" name="payment_mode">
                                    <option value="">Select Payment Mode</option>
                                    <option value="MPESA">Mpesa</option>
                                    <option value="BANK-TRANSFER">Bank Transfer</option>
                                    <option value="CHEQUE">Cheque</option>
                                    <option value="OTHER">Other</option>
                                </x-form.select2>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.input type="date" label="Payment Date" wire:model="payment_date" name="payment_date" />
                            </div>
                            <div class="col-md-4">
                                <x-form.input label="Payment Reference" placeholder="REFERENCE" wire:model="payment_reference" name="payment_reference" />
                            </div>
                            <div class="col-md-4">
                                <x-form.input type="number" label="Amount" placeholder="0.00" wire:model="amount" name="amount" />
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
                                <x-action.button text="Submit" type="submit" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </x-card.base>
    </main>
</x-layouts.page>

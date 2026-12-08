<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $bankAccount?->account_number ?? 'Create Bank Account' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Bank Accounts" href="{{ route('bank-accounts.index') }}" />

            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('bank-accounts.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.select label="Bank" wire:model.live.debounce.750ms="bank_id" name="bank_id">
                                <option value="">Select Bank</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.select label="Branch" wire:model="branch_id" name="branch_id">
                                <option value="">Select Branch</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->branch_name }}</option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <x-form.input label="Account Number" placeholder="Account Number" wire:model="account_number" name="account_number" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Account Name" placeholder="Account Name" wire:model="account_name" name="account_name" />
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

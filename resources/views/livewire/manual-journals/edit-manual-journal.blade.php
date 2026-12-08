<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $manualJournal?->reference_number ?? 'Create Journal' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Journal Entries" href="{{ route('transactions') }}" />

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
                    <div class="row mb-3">
                        <div class="col-md-9">
                            <x-form.input type="date" label="Date" wire:model="date" name="date" />
                        </div>

                    </div>
                    <div class="row mb-2">
                        <div class="col-md-9">
                            <x-form.input label="Note" wire:model="notes" name="notes" />
                        </div>
                    </div>
                    <br>
                    <x-card.base>
                        <h4>Journal Account Items</h4>
                        @foreach ($fields as $field)
                            <div class="d-flex col-9 align-items-end" wire:key="{{ $field['id'] ?? $field['uuid'] }}">
                                <div class="px-2">
                                    <x-action.button outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                                </div>
                                <div class="row g-2 flex-grow-1">
                                    <div class="col-12 col-md-6">
                                        <x-form.select label="Account*" wire:model="fields.{{ $loop->index }}.account_id" name="fields.{{ $loop->index }}.account_id">
                                            <option value="">Select Account</option>
                                            @foreach ($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                                            @endforeach
                                        </x-form.select>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Debit*" wire:model.lazy="fields.{{ $loop->index }}.debit" name="fields.{{ $loop->index }}.debit" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Credit*" wire:model.lazy="fields.{{ $loop->index }}.credit"
                                            name="fields.{{ $loop->index }}.credit" />
                                    </div>
                                </div>
                            </div>
                            <br>
                        @endforeach
                        <div class="d-flex justify-content-center mt-2">
                            <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                        </div>
                    </x-card.base>
                    <br>
                    <x-card.base>
                        <div class="row col-md-9">
                            <div class="col-md-6">
                                <x-form.input type="number" label="Total Credit" wire:model="total_credit" name="total_credit" disabled />
                            </div>
                            <div class="col-md-6">
                                <x-form.input type="number" label="Total Debit" wire:model="total_debit" name="total_debit" disabled />
                            </div>
                        </div>
                    </x-card.base>

                    <x-card.base>
                        <h4>Journal Bank Account Items</h4>
                        @foreach ($bankFields as $field)
                            <div class="d-flex col-9 align-items-end" wire:key="{{ $field['id'] ?? $field['uuid'] }}">
                                <div class="px-2">
                                    <x-action.button outline="1" wire:click="removeBankField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                                </div>
                                <div class="row g-2 flex-grow-1">
                                    <div class="col-12 col-md-6">
                                        <x-form.select label="Account*" wire:model="bankFields.{{ $loop->index }}.bank_account_id"
                                            name="bankFields.{{ $loop->index }}.bank_account_id">
                                            <option value="">Select Bank Account</option>
                                            @foreach ($bankAccounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->account_name }}</option>
                                            @endforeach
                                        </x-form.select>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Debit*" wire:model.lazy="bankFields.{{ $loop->index }}.debit"
                                            name="bankFields.{{ $loop->index }}.debit" />
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <x-form.input type="number" label="Credit*" wire:model.lazy="bankFields.{{ $loop->index }}.credit"
                                            name="bankFields.{{ $loop->index }}.credit" />
                                    </div>
                                </div>
                            </div>
                            <br>
                        @endforeach
                        <div class="d-flex justify-content-center mt-2">
                            <x-action.button text="Add Bank Field" outline="1" wire:click="addBankField" icon="fa-solid fa-plus" />
                        </div>
                    </x-card.base>
                    <br>
                    <x-card.base>
                        <div class="row col-md-9">
                            <div class="col-md-6">
                                <x-form.input type="number" label="Total Credit" wire:model="total_bank_credit" name="total_bank_credit" disabled />
                            </div>
                            <div class="col-md-6">
                                <x-form.input type="number" label="Total Debit" wire:model="total_bank_debit" name="total_bank_debit" disabled />
                            </div>
                        </div>
                    </x-card.base>
                    <div class="row">
                        <div style="padding-top: 10px;">
                            <x-action.button text="Submit" type="submit" />
                        </div>
                    </div>
                </form>
            </div>
        </div>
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
</x-layouts.page>

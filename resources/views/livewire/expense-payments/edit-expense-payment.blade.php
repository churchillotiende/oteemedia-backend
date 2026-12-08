<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $expensePayment?->reference_number ?? 'Add Expense Payment' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Expense Payments" href="{{ route('expenses-payments.index') }}" />
            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('expenses-payments.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <form wire:submit.prevent="submit" class="d-flex flex-column gap-1">
        <x-card.base>
            <div class="row">
                <div class="col-md-4">
                    <x-form.select label="Reference" wire:model.live.debounce.750ms="expense_id" name="expense_id">
                        <option value="">Select Expense</option>
                        @foreach ($expenses as $expense)
                            <option value="{{ $expense->id }}">
                                {{ $expense->reference_number }}-{{ $expense->document_reference_number }}
                            </option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.input type="date" label="Date" wire:model="date" name="date" />
                </div>
                <div class="col-md-4">
                    <x-form.select label="Payment Mode" wire:model="payment_mode" name="payment_mode">
                        <option value="">Select Payment Mode</option>
                        <option value="MPESA">Mpesa</option>
                        <option value="BANK-TRANSFER">Bank Transfer</option>
                        <option value="CHEQUE">CHEQUE</option>
                    </x-form.select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-4">
                    <x-form.input type="number" label="amount" placeholder="0.00" wire:model="amount" step="0.01" name="amount" />
                </div>
                <div class="col-md-4">
                    <x-form.input label="Reference" placeholder="REFERENCE" wire:model="reference" name="reference" />
                </div>

                <div class="col-md-4">
                    <x-form.select label="Paid From Account" wire:model="account_id" name="account_id">
                        <option value="">Select Account</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }}
                            </option>
                        @endforeach
                    </x-form.select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-4">
                    <x-form.select label="Recongnise on" wire:model="expense_account" name="expense_account">
                        <option value="">Select Expense Account</option>
                        @foreach ($expense_accounts as $expense_account)
                            <option value="{{ $expense_account->id }}">{{ $expense_account->name }}
                            </option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.select label="Donor Account" wire:model="donor_id" name="donor_id">
                        <option value="">Select Donor Account</option>
                        @foreach ($donors as $donor)
                            <option value="{{ $donor->id }}">{{ $donor->name }}
                            </option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-md-4">
                    <x-form.input label="Payment Reference / Cheque Number" wire:model="cheque_number" name="cheque_number" />
                </div>
            </div>
            <br>

            <div class="row">
                <div class="col-md-6">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model.live="requires_declaration" name="requires_declaration" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 pt-1 text-nowrap d-flex flex-column">
                            <span>{{ $requires_declaration ? 'Requires declaration' : 'Requires declaration' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <br />

            <div class="{{ $showDeclarationForm ? '' : 'd-none' }}">
                <div class="row">
                    <div class="col-md-6">
                        <x-form.select label="Reference" wire:model.live.debounce.750ms="employee_id" name="employee_id">
                            <option value="">Select Employee</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->first_name }} {{ $employee->surname }}
                                </option>
                            @endforeach
                        </x-form.select>
                    </div>
                    <div class="col-md-6">
                        <x-form.input type="date" label="Declaration Date" wire:model="declaration_date" name="declaration_date" />
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
                </div>
            </div>
        </x-card.base>

        <x-card.base>
            <h4 class ="mb-3">Support Documents</h4>
            @foreach ($media as $i => $field)
                <div class="d-flex col-12 align-items-end mb-2" wire:key="{{ $field['uuid'] }}">
                    <div class="px-2">
                        <x-action.button outline="1" wire:click="removeMedia({{ $i }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                    </div>

                    <div class="row g-2 flex-grow-1" wire:key="{{ $field['uuid'] }}">
                        <div class="col-12 col-md-6">
                            <x-form.input type="text" label="Document Name" placeholder="Document Name" wire:model="media.{{ $i }}.name"
                                name="media.{{ $i }}.name" />
                        </div>

                        <div class="col-12 col-md-6">
                            <x-form.input type="file" wire:model="media.{{ $i }}.path" name="media.{{ $i }}.path" accept="application/pdf">
                                <x-slot:label>
                                    <span class="d-flex justify-content-between w-100">
                                        <span>Document</span>
                                        @if ($field['current_path'])
                                            <a href="{{ \Storage::url($field['current_path']) }}" target="_blank" rel="noopener noreferrer">
                                                Download Current
                                            </a>
                                        @endif
                                    </span>
                                </x-slot:label>
                            </x-form.input>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="d-flex justify-content-center mt-2">
                <x-action.button text="Add Media" outline="1" wire:click="addMedia" icon="fa-solid fa-plus" />
            </div>
        </x-card.base>

        <x-card.base>
            <x-action.button text="Submit" type="submit" />
        </x-card.base>
    </form>
</x-layouts.page>

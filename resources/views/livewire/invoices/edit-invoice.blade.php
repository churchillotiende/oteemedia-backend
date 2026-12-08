<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $invoice?->reference_number ?? 'Post an Invoice' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Invoices" href="{{ route('invoices.index') }}" />

            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('invoices.index') }}" />
        </x-slot>
    </x-layouts.page-header>
    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="col-md-12">
                    <form wire:submit.prevent="submit">
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 id="supplierSelect" label="Supplier" wire:model.live.debounce.750ms="supplier_id" name="supplier_id">
                                    <option value="">Select Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </x-form.select2>
                            </div>
                            <div class="col-md-6">
                                <x-form.input type="date" label="Date" wire:model="invoice_date" name="invoice_date" />
                            </div>

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select label="Tax" wire:model.live.debounce.750ms.prevent="tax" name="tax" :disabled="!$tax_active">
                                    <option value="">Select Tax</option>
                                    @foreach ($taxes as $tax)
                                        <option value="{{ $tax->tax }}">{{ $tax->name }} - {{ $tax->tax }} %
                                        </option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-6">
                                <x-form.select label="Tax Type" wire:model.live.debounce.750ms="tax_type" name="tax_type" :disabled="!$tax_active">
                                    <option value="">Select Tax Type</option>
                                    <option value="EXCLUSIVE">EXCLUSIVE</option>
                                    <option value="INCLUSIVE">INCLUSIVE</option>
                                </x-form.select>
                            </div>

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input type="date" label="Due Date" wire:model="due_date" name="due_date" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select2 id="bankAccountSelect" label="Payment Account" wire:model="bank_account_id" name="bank_account_id">
                                    <option value="">Select Account</option>
                                    @foreach ($bankAccounts as $bankAccount)
                                        <option value="{{ $bankAccount->id }}">{{ $bankAccount->name }}</option>
                                    @endforeach
                                </x-form.select2>
                            </div>
                            <div hidden class="col-md-">
                                <x-form.select2 id="accountSelect" label="Income Category" wire:model="account_id" name="account_id">
                                    <option value="">Select Account</option>
                                    @foreach ($accounts as $account)
                                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                                    @endforeach
                                </x-form.select2>
                            </div>

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <x-form.select2 id="donorAccount" label="Donor Account" wire:model.live.debounce.750ms="donor_id" name="donor_id">
                                    <option value="-1">--Select Donor Account--</option>
                                    @foreach ($donorAccounts as $account)
                                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                                    @endforeach
                                </x-form.select2>
                            </div>
                            <div class="col-md-4">
                                <x-form.select2 id="projectSelect" label="Project" wire:model.live.debounce.750ms="project_id" name="project_id">
                                    <option value="-1">--Select Project--</option>
                                    @if (!empty($projects))
                                        @foreach ($projects as $project)
                                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                                        @endforeach
                                    @endif
                                </x-form.select2>
                            </div>
                            <div class="col-md-4">
                                <x-form.select label="Sub Project" wire:model="sub_project_id" name="sub_project_id">
                                    <option value="-1">--Select Budgetline--</option>
                                    @if (!empty($subProjects))
                                        @foreach ($subProjects as $project)
                                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                                        @endforeach
                                    @endif
                                </x-form.select>
                            </div>
                        </div>
                        <br>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select label="Type" wire:model="type" name="type">
                                    <option value="" disabled>--Select type--</option>
                                    @foreach ($types as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-6">
                                <x-form.input label="Name" wire:model="name" name="name" />
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input label="Class" wire:model="class" name="class" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select label="Conversion rate" wire:model="currency_conversion_rate_id" name="currency_conversion_rate_id" type="number" step="0.001">
                                    <option value="-1">--Select Currency Conversion Rate--</option>
                                    @foreach ($conversionRates as $rate)
                                        <option value="{{ $rate->id }}">{{ $rate->conversion_rate }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select label="System Code" wire:model="system_code_id" name="system_code_id" type="number">
                                    <option value="-1">--Select Budget Code--</option>
                                    @foreach ($codes as $code)
                                        <option value="{{ $code->id }}">{{ $code->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                        </div>
                        <div hidden class="row">
                            <div class="col-md-12">
                                <x-form.input label="Terms" placeholder="Pay on or before due date" wire:model="terms" name="terms" />
                            </div>
                        </div>
                        <br>
                        <div hidden class="row">
                            <div class="col-md-12">
                                <x-form.input label="Title" placeholder="Title" wire:model="title" name="title" />
                            </div>
                        </div>

                        <br>
                        <x-card.base>
                            <h4>Invoice Items</h4>
                            @foreach ($fields as $k => $field)
                                {{-- <div class="d-flex col-12 align-items-end" wire:key="{{ $field['id'] ?? $field['uuid'] }}"> --}}
                                <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                                    <div class="px-2">
                                        <x-action.button outline="1" wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger"
                                            size="sm" />
                                    </div>
                                    <div class="row g-2 flex-grow-1">
                                        <div class="col-12 col-md-3">
                                            <x-form.input label="Item*" placeholder="Item" wire:model="fields.{{ $loop->index }}.item"
                                                name="fields.{{ $loop->index }}.item" />
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <x-form.input type="number" label="Quantity*" wire:model.live.debounce.750ms="fields.{{ $loop->index }}.quantity"
                                                name="fields.{{ $loop->index }}.quantity" />
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <x-form.input type="number" label="Unit Price*" placeholder="Unit Price"
                                                wire:model.live.debounce.750ms="fields.{{ $loop->index }}.rate" name="fields.{{ $loop->index }}.rate" />
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <x-form.input type="number" label="Amount*" placeholder="Amount" wire:model="fields.{{ $loop->index }}.amount"
                                                name="fields.{{ $loop->index }}.amount" disabled />
                                        </div>
                                    </div>
                                </div>
                                <br>
                            @endforeach
                            <div class="d-flex justify-content-center mt-2">
                                <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                            </div>
                        </x-card.base>
                        <div class="row py-4"></div>
                        <x-card.base>
                            <div class="row">
                                <div class="col-md-4">
                                    <x-form.input type="number" label="Sub Total" wire:model="subtotal" disabled />
                                </div>
                                <div class="col-md-4">
                                    <x-form.input type="number" label="Tax" wire:model="tax_amount" disabled />
                                </div>
                                <div class="col-md-4">
                                    <x-form.input type="number" label="Grand Total" wire:model="total" disabled />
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
        </x-card.base>
    </main>
    {{-- <div class="row">
        <div class="col-md-12">
            <form wire:submit.prevent="submit">
                <div class="row">
                    <div class="col-md-4">
                        <x-form.select label="supplier" wire:model="supplier_id" required>
                            <option value="">Select supplier</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </x-form.select>
                    </div>
                    <div class="col-md-4">
                        <x-form.input type="date" label="Date" wire:model="invoice_date" required />
                    </div>
                    <div class="col-md-4">
                        <x-form.input type="date" label="Due Date" wire:model="due_date" required />
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-4">
                        <x-form.select label="Tax" wire:model="tax">
                            <option value="">Select Tax</option>
                            @foreach ($taxes as $tax)
                                <option value="{{ $tax->tax }}">{{ $tax->tax }} %</option>
                            @endforeach
                        </x-form.select>
                    </div>
                    <div class="col-md-4">
                        <x-form.select label="Payment Account" wire:model="bank_account_id" required>
                            <option value="">Select Account</option>
                            @foreach ($bankAccounts as $bankAccount)
                                <option value="{{ $bankAccount->id }}">{{ $bankAccount->bank }} ::
                                    {{ $bankAccount->account_number }} </option>
                            @endforeach
                        </x-form.select>
                    </div>
                    <div class="col-md-4">
                        <x-form.select label="Credit Period" wire:model="credit_period">
                            <option value="1">On Receipt</option>
                            <option value="14">Valid for 14 days</option>
                            <option value="30">Valid for 30 days</option>
                            <option value="45">Valid for 45 days</option>
                            <option value="60">Valid for 60 days</option>
                            <option value="90">Valid for 90 days</option>
                        </x-form.select>
                    </div>

                </div>
                <br>
                <div class="row">
                    <div class="row col-md-4">
                        <div class="col-md-6">
                            <x-form.select label="Currency" wire:model="currency">
                                <option value="KSH">KSH</option>
                                <option value="USD">USD</option>
                                <option value="EURO">EURO</option>
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="number" label="Exchange Rate" placeholder="0.0000"
                                wire:model="exchange_rate" />
                        </div>
                    </div>
                    <div class="col-md-4">

                    </div>
                    <div class="col-md-4">
                        <x-form.input label="Terms" placeholder="Pay on or before due date" wire:model="terms" />
                    </div>

                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <x-form.textarea label="Title" placeholder="Title" wire:model="title" />
                    </div>
                </div>

                <br>
                <x-card.base>
                    <h4>Invoice Items</h4>
                    @foreach ($fields as $key => $field)
                        <div class="d-flex col-12 align-items-end" wire:key="{{ $field['id'] ?? $field['uuid'] }}">
                            <div class="px-2">
                                <x-action.button outline="1" wire:click="removeField({{ $loop->index }})"
                                    icon="fa-solid fa-trash" color="danger" size="sm" />
                            </div>
                            <div class="row g-2 flex-grow-1">
                                <div class="col-12 col-md-3">
                                    <x-form.input label="Item*" placeholder="Item"
                                        wire:model="fields.{{ $loop->index }}.item"
                                        name="fields.{{ $loop->index }}.item" />
                                </div>
                                <div class="col-12 col-md-3">
                                    <x-form.input type="number" label="Quantity*"
                                        wire:model.live.debounce.750ms="fields.{{ $loop->index }}.quantity"
                                        name="fields.{{ $loop->index }}.quantity" />
                                </div>
                                <div class="col-12 col-md-3">
                                    <x-form.input type="number" label="Rate*" placeholder="Rate"
                                        wire:model.live.debounce.750ms="fields.{{ $loop->index }}.rate"
                                        name="fields.{{ $loop->index }}.rate" />
                                </div>
                                <div class="col-12 col-md-3">
                                    <x-form.input type="number" label="Amount*" placeholder="Amount"
                                        wire:model.live.debounce.750ms="fields.{{ $loop->index }}.amount"
                                        name="fields.{{ $loop->index }}.amount" disabled />
                                </div>
                            </div>
                        </div>
                        <br>
                    @endforeach
                    <div class="d-flex justify-content-center mt-2">
                        <x-action.button text="Add Field" outline="1" wire:click="addField"
                            icon="fa-solid fa-plus" />
                    </div>
                </x-card.base>

                <div class="row">
                    <div style="padding-top: 10px;">
                        <x-action.button text="Submit" type="submit" />
                    </div>
                </div>
            </form>
        </div>
    </div> --}}
</x-layouts.page>

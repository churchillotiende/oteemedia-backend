<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Expense">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View expense" />
        </x-slot>
        <x-slot:actions>
            @if ($expense->status == 'UNPAID')
                <x-action.button class="btn-sm" text="Make Payment" icon="fa-solid fa-dollar" data-bs-toggle="modal" data-bs-target="#payExpense" />
            @elseif($expense->status == 'PARTIALY-PAID')
                <x-action.button class="btn-sm" text="Make Payment" icon="fa-solid fa-dollar" data-bs-toggle="modal" data-bs-target="#payExpense" />
            @elseif($expense->status == 'PAID')
                <x-action.button class="btn-sm btn-success" text="PAID" icon="fa-solid fa-dollar" />
            @endif
            <x-action.back-link href="{{ route('expenses-payments.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <h4>Details</h4>

            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Expense Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expense->reference_number }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Reference Type
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expense->reference_type }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Document Reference Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expense->document_reference_number }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expense->date }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Supplier
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expense->supplier?->name }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Expense Payment Status
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            @if ($expense->status == 'UNPAID')
                                <span class="badge bg-inverse-danger">unpaid</span>
                            @elseif($expense->status == 'PARTIALY-PAID')
                                <span class="badge bg-inverse-warning">partial</span>
                            @elseif($expense->status == 'PAID')
                                <span class="badge bg-inverse-success">paid</span>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Project
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expense->project?->name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expense->amount }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Due Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expense->due_date }}
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>

        <div class="py-2"></div>
        @if ($expense->notes)
            <x-card.base>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Notes
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $expense->notes }}
                            </div>
                        </div>
                    </div>
                </div>
            </x-card.base>
        @endif
        <div class="py-2"></div>

        @if ($expense->expensePayments)
            <x-card.base>
                <h4>Payments</h4>
                <x-data.table>
                    <x-slot:thead>
                        <th>#</th>
                        <th>Ref No</th>
                        <th>Receipt</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </x-slot>
                    <x-slot:tbody>
                        @forelse ($expense->expensePayments as $payment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $payment->reference_number }}</td>
                                <td>{{ $payment->receipt_no }}</td>
                                <td>{{ $payment->amount }}</td>
                                <td>{{ $payment->date }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    No payments have been made for this expense.
                                </td>
                            </tr>
                        @endforelse
                    </x-slot:tbody>
                </x-data.table>
            </x-card.base>
        @endif
    </main>

    @foreach ($media as $document)
        <div class="row" key="{{ $document->id }}">
            <div class="col-4 col-md-4 py-2">
                {{ $document->name }}
            </div>
            <div class="col-8 col-md-8 py-2">
                <a href="{{ $document->path }}" target="_blank" rel="noopener noreferrer">
                    Download
                </a>
            </div>
        </div>
    @endforeach

    <x-layouts.modal id="payExpense" title="Add Payment for Expense" size="lg">
        <form class="" wire:submit.prevent="payExpense">
            <div class="row">
                <div class="col-md-12">
                    <x-form.input label="Expense Id" wire:model="expenseId" disabled />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.input type="number" label="Amount" wire:model="amount" name="amount" required step=".0002" />

                </div>
                <div class="col-md-6">
                    <x-form.input type="date" label="Date" wire:model="payment_date" name="payment_date" />
                </div>
            </div>
            <br>
            <div class="row">
                <x-form.select label="Payment Method" wire:model="payment_method" name="payment_method">
                    <option value="">Select payment method</option>
                    <option value="mpesa">MPESA</option>
                    <option value="cheque">CHEQUE</option>
                    <option value="bank-transfer">BANK TRANSFER</option>
                    <option value="other">OTHER</option>
                </x-form.select>
            </div>
            <br>
            <div class="row">
                <x-form.select2 id="approvedBySelect" label="Approved By" wire:model="approved_by" name="approved_by">

                    <option value="">Select Approver</option>
                    @foreach ($employees as $approver)
                        <option value="{{ $approver->id }}">{{ $approver->name }}{{ $approver->surname }}</option>
                    @endforeach
                </x-form.select2>
            </div>
            <br>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.select label="Recognise on" wire:model="debitaccountId" name="debitaccountId">
                        <option value="">Select Expense Account</option>
                        @foreach ($expense_accounts as $expense_account)
                            <option value="{{ $expense_account->id }}">{{ $expense_account->name }}
                            </option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-md-6">
                    <x-form.select label="Payment Account" name="accountId" wire:model="accountId">
                        <option value="-1" disabled>--Payment Account--</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>

            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.select label="Donor Account" wire:model="donor_id" name="donor_id">
                        <option value="">Select Donor Account</option>
                        @foreach ($donors as $donor)
                            <option value="{{ $donor->id }}">{{ $donor->name }}
                            </option>
                        @endforeach
                    </x-form.select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.select label="Project" wire:model="project_id" name="project_id">
                        <option value="">Select Project</option>
                        @if (!empty($projects))
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}
                                </option>
                            @endforeach
                        @endif
                    </x-form.select>
                </div>
                <div class="col-md-6">
                    <x-form.select label="Sub Project" wire:model="sub_project_id" name="sub_project_id">
                        <option value="">Select Sub Project</option>
                        @if (!empty($subProjects))
                            @foreach ($subProjects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}
                                </option>
                            @endforeach
                        @endif
                    </x-form.select>
                </div>
            </div>
            <br>
            <div hidden class="row">
                <div class="col-md-6">
                    <x-form.input label="Receipt Number" wire:model="receipt_no" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="Payment Reference / Cheque Number" wire:model="cheque_number" name="cheque_number" />
                </div>
            </div>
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
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
                </div>
            </div>
            <br>
            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Pay" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>

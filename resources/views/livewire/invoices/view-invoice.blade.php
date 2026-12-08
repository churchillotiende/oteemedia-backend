{{-- Amount field cannot be greater than the invoice total amount --}}
{{-- Recognise on Account on payment modal --}}
<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Invoices">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Invoice" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('payments.index') }}" />

            @if ($invoice->status == 'UNPAID')
                <x-action.button class="btn-sm" text="Make Payment" icon="fa-solid fa-dollar" data-bs-toggle="modal" data-bs-target="#payInvoice" />
            @elseif($invoice->status == 'PARTIALY-PAID')
                <x-action.button class="btn-sm" text="Make Payment" icon="fa-solid fa-dollar" data-bs-toggle="modal" data-bs-target="#payInvoice" />
            @elseif($invoice->status == 'PAID')
                <x-action.button class="btn-sm btn-success" text="PAID" icon="fa-solid fa-dollar" />
            @endif

            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="printInvoice({{ $invoiceId }})" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <h4>Invoice Details</h4>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Invoice Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->reference_number }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Invoice Date
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->invoice_date }}
                        </div>
                    </div>
                </div>
                @if ($invoice->tax)
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->tax }}% - {{ $invoice->tax_type }}
                        </div>
                    </div>
                @endif
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Invoice Payment Status
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        @if ($invoice->status == 'UNPAID')
                            <span class="badge bg-inverse-danger">unpaid</span>
                        @elseif($invoice->status == 'PARTIALY-PAID')
                            <span class="badge bg-inverse-warning">partial</span>
                        @elseif($invoice->status == 'PAID')
                            <span class="badge bg-inverse-success">paid</span>
                        @endif
                    </div>
                </div>
                {{-- TODO::Add overdue status --}}
                {{-- <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Invoice Payment Status
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        @if ($invoice->status == 'UNPAID')
                            <span class="badge bg-inverse-danger">unpaid</span>
                        @elseif($invoice->status == 'PARTIALY-PAID')
                            <span class="badge bg-inverse-warning">partial</span>
                        @elseif($invoice->status == 'PAID')
                            <span class="badge bg-inverse-success">paid</span>
                        @endif
                    </div>
                </div> --}}
            </div>
        </x-card.base>
        <br>

        <div class="py-2"></div>

        @if ($invoice->title)
            <x-card.base>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-4 col-md-4 py-2">
                                Title
                            </div>
                            <div class="col-8 col-md-8 py-2">
                                {{ $invoice->title }}
                            </div>
                        </div>
                    </div>
                </div>
            </x-card.base>
        @endif
        <br>

        <div class="py-2"></div>

        <x-card.base>
            <h4>Invoice Items</h4>
            <x-data.table>
                <x-slot:thead>
                    <th>#</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Sub Total</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($invoice->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['item'] }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>{{ $item['rate'] }}</td>
                            <td>{{ $item['amount'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                No Items were found
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>
        <div class="py-2"></div>

        <x-card.base>
            <h4>Payment Details</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Bank
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->bankAccount?->bank?->name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Account Name
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->bankAccount?->account_name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Account Number
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->bankAccount?->account_number }}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Sub Total
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->subtotal }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Tax
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->tax_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Total Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->total }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Withheld Amount
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->total - $invoice->paid() + $invoice->refunded() }}
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Overpayment
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $invoice->paid() - $invoice->total - $invoice->refunded() }}
                        </div>
                    </div> --}}
                </div>
            </div>
        </x-card.base>
        <div class="py-2"></div>

        @if ($invoice->payment)
            <x-card.base>
                <h4>Payments</h4>
                <x-data.table>
                    <x-slot:thead>
                        <th>#</th>
                        <th>Ref No</th>
                        <th>Receipt</th>
                        <th>Total Amount</th>
                        <th>Withheld Amount</th>
                        <th>Amount Paid</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </x-slot>
                    <x-slot:tbody>
                        @forelse ($invoice->payment as $payment)
                            <tr>
                                <td>
                                    <a wire:click="exportExcel({{ $payment->id }})">
                                        <i class="fas fa-file-excel" style="font-size: 12px; margin-left: 5px; color: green;"></i>
                                    </a>
                                    <a wire:click="exportPdf({{ $payment->id }})">
                                        <i class="fas fa-file-pdf" style="font-size: 12px; margin-left: 5px; color: red;"></i>
                                    </a>
                                </td>
                                <td>{{ $payment->reference_number }}</td>
                                <td>{{ $payment->receipt_no }}</td>
                                <td>{{ $payment->amount }}</td>
                                <td>{{ $payment->withholding_tax }}</td>
                                <td>{{ $payment->amount_paid }}</td>
                                <td>{{ $payment->payment_date }}</td>
                                <td>
                                    {{-- Only View Action for either print Totals for the amount columns, Export in excel and pdf(On the id) --}}
                                    <div class="dropdown dropdown-action">
                                        <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                class="material-icons">more_vert</i></a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @can('payments.update')
                                                <a class="dropdown-item" href="{{ route('payment.edit', $payment->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                            @endcan
                                            {{-- @can('payments.view')
                                                <a class="dropdown-item"
                                                    href="{{ route('payment.view', $payment->id) }}"><i
                                                        class="fa-solid fa-eye m-r-5"></i> View</a>
                                            @endcan --}}
                                            @can('payments.delete')
                                                <button class="dropdown-item" wire:click="confirmDelete({{ $payment->id }})" data-bs-toggle="modal" data-bs-target="#deletePayment"><i
                                                        class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    No payments have been made to this invoice.
                                </td>
                            </tr>
                        @endforelse
                    </x-slot:tbody>
                </x-data.table>
            </x-card.base>
        @endif

        <div class="py-2"></div>

        @if ($invoice->refund)
            <x-card.base>
                <h4>Refunds</h4>
                <x-data.table>
                    <x-slot:thead>
                        <th>#</th>
                        <th>Ref No</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </x-slot>
                    <x-slot:tbody>
                        @forelse ($invoice->refund as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->reference_number }}</td>
                                <td>{{ $item->amount_to_be_refunded }}</td>
                                <td>{{ $item->date }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    No refunds have been made to this invoice.
                                </td>
                            </tr>
                        @endforelse
                    </x-slot:tbody>
                </x-data.table>
            </x-card.base>
        @endif
    </main>

    <x-layouts.modal id="deletePayment" title="Are you sure you want to delete the payment?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>

    <x-layouts.modal id="payInvoice" title="Add Payment for Invoice" size="lg">
        <form class="" wire:submit.prevent="payInvoice">
            <div class="row hidden">
                <div class="col-md-12">
                    <x-form.input label="Invoice Id" wire:model="invoiceId" disabled />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.input type="number" label="Amount" wire:model="amount" step="0.01" name="amount" />

                </div>
                <div class="col-md-6">
                    <x-form.input type="date" label="Payment date" wire:model="payment_date" name="payment_date" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.select2 id="accountSelect" label="Recognise On" name="debitaccountId" wire:model="debitaccountId">
                        <option value="-1" disabled>--Debit Account--</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                        @endforeach
                    </x-form.select2>
                </div>
                <div class="col-md-6">
                    <x-form.select label="Payment Account" name="accountId" wire:model="accountId">
                        <option value="-1" disabled>--Payment Account--</option>
                        @foreach ($bankAccounts as $account)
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
            @if ($invoice->tax_type === 'INCLUSIVE')
                <div class="col-12 col-md-6 pt-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model="checkbox" wire:click="toggleCheckbox" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 pt-1 text-nowrap d-flex flex-column">
                            <span>Deduct Withholding Tax</span>
                        </div>
                    </div>
                </div>
            @endif
            <br>
            @if ($checkbox)
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input type="number" label="Withholding %" name="withholdingPercent" wire:model="withholdingPercent" /> <!-- Bind to a property -->
                    </div>
                </div>
            @endif
            <br>
            <div class="row">
                <x-form.select label="Payment Method" wire:model="payment_method" name="payment_method">

                    <option value="">Select payment method</option>
                    <option value="cheque">CHEQUE</option>
                    <option value="bank-transfer">BANK TRANSFER</option>
                    <option value="other">OTHER</option>
                </x-form.select>
            </div>
            <br />
            <div class="row">
                <x-form.select label="Approved By" wire:model="approved_by" name="approved_by">

                    <option value="">Select Approver</option>
                    @foreach ($approvers as $approver)
                        <option value="{{ $approver->id }}">{{ $approver->name }}{{ $approver->surname }}</option>
                    @endforeach
                </x-form.select>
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

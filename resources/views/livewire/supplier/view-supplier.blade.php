<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Suppliers">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Supplier" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('suppliers.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <div class="card tab-box">
        <div class="row user-tabs">
            <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                <ul class="nav nav-tabs nav-tabs-bottom">
                    <li class="nav-item"><a href="#supplier_profile" data-bs-toggle="tab" class="nav-link active">Profile</a>
                    </li>
                    <li class="nav-item"><a href="#supplier_contacts" data-bs-toggle="tab" class="nav-link">Contacts</a>
                    </li>
                    <li class="nav-item"><a href="#supplier_transactions" data-bs-toggle="tab" class="nav-link">Transactions</a>
                    </li>
                    {{-- <li class="nav-item"><a href="#statement_on_account" data-bs-toggle="tab" class="nav-link">Statement
                            on Account</a>
                    </li> --}}
                    <li class="nav-item"><a href="#sent_email" data-bs-toggle="tab" class="nav-link">Sent Email</a>
                </ul>
            </div>
        </div>
    </div>

    <div class="tab-content">
        <div id="supplier_profile" class="pro-overview tab-pane fade show active">
            <div class="row">
                <div class="col-md-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <h4>Supplier Details</h4>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Company Name
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->company_name }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Name
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->name }}
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Email
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->email }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Phone
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->phone_number }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Country
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->country?->name }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Billed From
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier?->billed_from }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Is Tax Exempt?
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            @if ($supplier->is_tax_exempted == 1)
                                                YES
                                            @else
                                                NO
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Opening Balance
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->opening_balance }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Recognised on Account
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->account?->name }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="row">
                                            <div class="col-4 col-md-4 py-2">
                                                Notes
                                            </div>
                                            <div class="col-8 col-md-8 py-2">
                                                {{ $supplier->notes }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="supplier_contacts" class="tab-pane fade ">
            <div class="row">
                <div class="col-md-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <h4>Contacts</h4>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Spouse Name
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->spouse_name }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Contact Birthday
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $supplier->contacts_birthday }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="supplier_transactions">
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" outline='1' wire:click.prevent="exportExcel" />
            <div class="table-responsive table-newdatatable">
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>Transaction Number</th>
                            <th>Date </th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>
                                    <a class="text-primary" href="{{ route('expense.view', $transaction->id) }}">
                                        {{ $transaction->reference_number }}
                                    </a>
                                </td>
                                <td>{{ $transaction->date }}</td>
                                <td>
                                    @if ($transaction->status == 'UNPAID')
                                        <span class="badge bg-inverse-danger">unpaid</span>
                                    @elseif($transaction->status == 'PARTIALY-PAID')
                                        <span class="badge bg-inverse-warning">partial</span>
                                    @elseif($transaction->status == 'PAID')
                                        <span class="badge bg-inverse-success">paid</span>
                                    @endif
                                </td>
                                <td>{{ $transaction->amount }}</td>
                                <td>Dummy Paid</td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6">
                                    No Transactions were found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="statement_on_account">
            <div class="table-responsive table-newdatatable">
                <x-action.button class="btn-sm float-end my-2" text="Print" icon="fa-solid fa-print" wire:click="printSupplierStatementOnAccount({{ $supplier->id }})" />
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Type </th>
                            <th>Note </th>
                            <th>Amount</th>
                            <th>Paid</th>
                            {{-- <th>Balance</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($statementOnAccount as $item)
                            <tr>
                                <th>{{ $loop->iteration }}</th>
                                <th>{{ $item->date }}</th>
                                <th>{{ $item->type }} </th>
                                <th>{{ $item->note }} </th>

                                {{-- TODO::Display Balance for supplier --}}
                                <th>{{ $item->credit }}</th>
                                <th>{{ $item->debit }}</th>
                                {{-- <th>Balance</th> --}}
                            </tr>
                        @empty
                            <tr colspan="6">
                                <td>
                                    No data found for this supplier.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="sent_email">
            <div class="table-responsive table-newdatatable">
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Type </th>
                            <th>Note </th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($emails as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->date }}</td>
                                <td>{{ $item->type }} </td>
                                <td>{{ $item->note }} </td>
                            </tr>
                        @empty
                            <tr colspan="6">
                                <td>
                                    No emails found for this supplier.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    </main>
</x-layouts.page>

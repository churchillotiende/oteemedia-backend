<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Clients">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Client" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('clients.index') }}" title="List Clients" />
        </x-slot>
    </x-layouts.page-header>

    {{-- <x-card.base> --}}

    <div class="card tab-box">
        <div class="row user-tabs">
            <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                <ul class="nav nav-tabs nav-tabs-bottom">
                    <li class="nav-item"><a href="#client_profile" data-bs-toggle="tab" class="nav-link active">Profile</a>
                    </li>
                    <li class="nav-item"><a href="#client_invoices" data-bs-toggle="tab" class="nav-link">Invoices</a>
                    </li>
                    <li class="nav-item"><a href="#statement_on_account" data-bs-toggle="tab" class="nav-link">Statement
                            on Account</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="tab-content">
        <div id="client_profile" class="pro-overview tab-pane fade show active">
            <div class="row">
                <div class="col-md-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <h3 class="card-title">Client Details</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Name
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $client->name }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Contact Person
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $client->contact_person }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Email
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $client->email }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Phone
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $client->phone_number }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Country
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $client->country?->name }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Address
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $client->address }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Is Tax Exempt?
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            @if ($client->is_tax_exempted == 1)
                                                YES
                                            @else
                                                NO
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Tax ID
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $client->tax_id }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Recognised on Account
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $client->account?->name }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-4 col-md-4 py-2">
                                                    Notes
                                                </div>
                                                <div class="col-8 col-md-8 py-2">
                                                    {{ $client->notes }}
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
        </div>

        <div class="tab-pane fade" id="client_invoices">
            <div class="table-responsive table-newdatatable">
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Invoice Number</th>
                            <th>Date </th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <a class="text-primary" href="{{ route('invoice.view', $invoice->id) }}">
                                        {{ $invoice->reference_number }}
                                    </a>
                                </td>
                                <td>{{ $invoice->invoice_date }}</td>
                                <td>
                                    @if ($invoice->status == 'UNPAID')
                                        <span class="badge bg-inverse-danger">unpaid</span>
                                    @elseif($invoice->status == 'PARTIALY-PAID')
                                        <span class="badge bg-inverse-warning">partial</span>
                                    @elseif($invoice->status == 'PAID')
                                        <span class="badge bg-inverse-success">paid</span>
                                    @endif
                                </td>
                                <td>{{ numberFormat($invoice->total) }}</td>
                                <td>{{ $invoice->paid() }}</td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6">
                                    No requisitions were found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="statement_on_account">
            <div class="table-responsive table-newdatatable">
                <x-action.button class="btn-sm float-end my-2" text="Print" icon="fa-solid fa-print" wire:click="printClientStatementOnAccount({{ $client->id }})" />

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

                                {{-- TODO::Display Balance for client --}}
                                <th>{{ $item->credit }}</th>
                                <th>{{ $item->debit }}</th>
                                {{-- <th>Balance</th> --}}
                            </tr>
                        @empty
                            <tr colspan="6">
                                <td>
                                    No data found for this client.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    {{-- </x-card.base> --}}
</x-layouts.page>

<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Partner Account">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View partner" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('partner-reports') }}" />
        </x-slot>
    </x-layouts.page-header>

    {{-- <x-card.base> --}}

    <div class="card tab-box">
        <div class="row user-tabs">
            <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                <ul class="nav nav-tabs nav-tabs-bottom">
                    <li class="nav-item"><a href="#partner_profile" data-bs-toggle="tab" class="nav-link active">Profile</a>
                    </li>
                    </li>
                    <li class="nav-item"><a href="#partner_projects" data-bs-toggle="tab" class="nav-link">Projects</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="tab-content">
        <div id="partner_profile" class="pro-overview tab-pane fade show active">
            <div class="row">
                <div class="col-md-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <h3 class="card-title">Partner Details</h3>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Name
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $partner->name }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Email
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $partner->email }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Sub-region node
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $partner->node }}
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Country
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $partner->country }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-md-4 py-2">
                                            Contact Person
                                        </div>
                                        <div class="col-8 col-md-8 py-2">
                                            {{ $partner->contact_name }}
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="partner_grants">
            <div class="table-responsive table-newdatatable">
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Grant Number</th>
                            <th>Amount </th>
                            <th>Received On</th>
                            <th>Project</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($grants as $grant)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <a class="text-primary" href="{{ route('grant.view', $grant->id) }}">
                                        {{ $grant->reference_number }}
                                    </a>
                                </td>
                                <td>{{ numberFormat($grant->amount) }}</td>

                                <td>{{ $grant->created_at->toDateTimeString() }}</td>
                                <td>
                                    {{-- <a class="text-primary" href="{{ route('project.view', $grant->id) }}"> --}}
                                    {{ $grant->project?->reference_no }}
                                    {{-- </a> --}}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6">
                                    No grants were found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="partner_projects">
            <div class="table-responsive table-newdatatable">
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Project Number</th>
                            <th>Name </th>
                            <th>Start Date </th>
                            <th>End Date </th>
                            <th>Budget</th>
                            <th>Expense</th>
                            <th>Expense Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{-- <a class="text-primary" href="{{ route('invoice.view', $invoice->id) }}"> --}}
                                    {{ $project?->reference_number ?? 'PR' . $project?->id }}
                                    {{-- </a> --}}
                                </td>
                                <td>{{ $project->name }}</td>
                                <td>{{ $project->start_date }}</td>
                                <td>{{ $project->end_date }}</td>
                                {{-- <td>
                                    @if ($invoice->status == 'UNPAID')
                                        <span class="badge bg-inverse-danger">unpaid</span>
                                    @elseif($invoice->status == 'PARTIALY-PAID')
                                        <span class="badge bg-inverse-warning">partial</span>
                                    @elseif($invoice->status == 'PAID')
                                        <span class="badge bg-inverse-success">paid</span>
                                    @endif
                                </td> --}}
                                <td>{{ $project?->budget->amount }}</td>
                                @foreach ($project->expensePayments as $expense_payment)
                                    <td>{{ $expense_payment->reference_number }}</td>
                                    <td>{{ $expense_payment->amount }}</td>
                                @endforeach
                                <td>{{ $project->status }}</td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6">
                                    No projects were found
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="statement_on_account">
            <div class="table-responsive table-newdatatable">
                <x-action.button class="btn-sm float-end my-2" text="Print" icon="fa-solid fa-print" wire:click="printpartnerStatementOnAccount({{ $partner->id }})" />
                <table class="table table-new custom-table mb-0 datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Total Grants</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($statementOnAccount as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{ $item->created_at->toDateString() }}
                                </td>

                                <td>{{ numberFormat($item->amount) }}</td>
                                <td>
                                    {{ numberFormat($item->balance) }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6">
                                    No data available.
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

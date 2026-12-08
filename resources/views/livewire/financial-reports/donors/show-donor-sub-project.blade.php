<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Project Budget Line Details">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Project Details" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <h4>Project Budget Line Overview</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="row py-2">
                        <div class="col-4">Budget Line</div>
                        <div class="col-8">{{ $project->name }}</div>
                    </div>
                    <div class="row py-2">
                        <div class="col-4">Start Date</div>
                        <div class="col-8">{{ $project->start_date }}</div>
                    </div>
                    <div class="row py-2">
                        <div class="col-4">End Date</div>
                        <div class="col-8">{{ $project->end_date }}</div>
                    </div>
                </div>
            </div>
        </x-card.base>

        <div class="py-3"></div>

        <!-- Expense Payments Section -->
        <x-card.base>
            <h4>Expense Payments</h4>
            @if ($expensePayments->isEmpty())
                <p>No expense payments found for this project.</p>
            @else
                <x-data.table>
                    <x-slot:thead>
                        <th>#</th>
                        <th>Payment ID</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </x-slot>
                    <x-slot:tbody>
                        @foreach ($expensePayments as $payment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $payment->reference_number }}</td>
                                <td>{{ $payment->amount }}</td>
                                <td>{{ $payment->date }}</td>
                            </tr>
                        @endforeach
                    </x-slot:tbody>
                </x-data.table>
            @endif
        </x-card.base>

        <div class="py-3"></div>

        <!-- Invoice Payments Section -->
        <x-card.base>
            <h4>Invoice Payments</h4>
            @if ($invoicePayments->isEmpty())
                <p>No invoice payments found for this project.</p>
            @else
                <x-data.table>
                    <x-slot:thead>
                        <th>#</th>
                        <th>Payment ID</th>
                        <th>Date</th>
                        <th>Amount</th>
                    </x-slot>
                    <x-slot:tbody>
                        @foreach ($invoicePayments as $invoicePayment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $invoicePayment->reference_number }}</td>
                                <td>{{ $invoicePayment->payment_date }}</td>
                                <td>{{ $invoicePayment->amount }}</td>
                            </tr>
                        @endforeach
                    </x-slot:tbody>
                </x-data.table>
            @endif
        </x-card.base>

        <div class="py-3"></div>
    </main>
</x-layouts.page>

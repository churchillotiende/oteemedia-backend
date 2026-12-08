<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Expense Payments">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Expense Payments" href="{{ route('expenses-payments.index') }}" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('expenses-payments.index') }}" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <h4>Expense Payment Details</h4>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Reference Number
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $expensePayment->reference_number }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Expense
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $expensePayment->expense->reference_number }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Date
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $expensePayment->date }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Payment Mode
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $expensePayment->payment_mode }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Amount
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $expensePayment->amount }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Reference
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $expensePayment->reference }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Paid By
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $expensePayment->paidBy?->first_name }} {{ $expensePayment->paidBy?->surname }}
                    </div>
                </div>
            </div>

        </div>
    </x-card.base>

    <div class="py-2"></div>

    <x-card.base>
        @if ($expensePayment->notes)
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-4 col-md-4 py-2">
                            Notes
                        </div>
                        <div class="col-8 col-md-8 py-2">
                            {{ $expensePayment->notes }}
                        </div>
                    </div>
                </div>
            </div>
        @endif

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

    </x-card.base>
</x-layouts.page>

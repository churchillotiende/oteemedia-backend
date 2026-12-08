<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Reports">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Balance Sheet" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-print" wire:click="printBalanceSheetExcel" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-print" wire:click="printBalanceSheetPDF" />
            <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal" />

        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <form wire:submit.prevent="submit">
                <div class="row">
                    <div class="col-md-4">
                        <x-form.input type="date" label="Balance Sheet as at:" wire:model.live.debounce.750ms="date" />
                    </div>
                    {{-- <div class="pt-4 col-md-4">
                        <x-action.button text="Search" type="submit" />
                    </div> --}}
                </div>
            </form>
        </x-card.base>
        <div class="py-2"></div>

        <x-card.base>
            <div class="pb-2 col-md-4 col-xl-3">
                <h4>Balance Sheet as at: {{ $date }} </h4>
            </div>
        </x-card.base>
        <x-card.base>
            <div class="content-body">
                <div class="row">
                    <div class="col-12">
                        @php
                            $balance_cluster = [];
                        @endphp
                        @foreach (['Asset', 'Equity', 'Liability', 'Summary'] as $i => $type)
                            <div class="card">
                                <div class="card-content print_me">
                                    @if ($i < 3)
                                        <h5 class="{{ $bg_styles[$i] }} p-1 white">{{ $type }} Accounts
                                        </h5>
                                        </h5>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Account No</th>
                                                    <th>Account</th>
                                                    <th colspan="2">Balance</th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th>{{ $date }}</th>
                                                    <th>{{ $oneYearPrev }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $ledger_balance = 0;
                                                    $prev_year_ledger_balance = 0;
                                                    $j = 0;
                                                    $k = 0;
                                                @endphp
                                                @foreach ($accounts as $account)
                                                    @php
                                                        $balance = 0;
                                                        $prevYearbalance = 0;

                                                        $debit = $account
                                                            ->transactions()
                                                            ->when(@$date, fn($q) => $q->whereDate('transaction_date', '<=', $date))
                                                            ->sum('debit');

                                                        $prevYeardebit = $account
                                                            ->transactions()
                                                            ->when(@$oneYearPrev, fn($q) => $q->whereDate('transaction_date', '<=', $oneYearPrev))
                                                            ->sum('debit');

                                                        $credit = $account
                                                            ->transactions()
                                                            ->when(@$date, fn($q) => $q->whereDate('transaction_date', '<=', $date))
                                                            ->sum('credit');

                                                        $prevYearcredit = $account
                                                            ->transactions()
                                                            ->when(@$oneYearPrev, fn($q) => $q->whereDate('transaction_date', '<=', $oneYearPrev))
                                                            ->sum('credit');

                                                        if ($account->account_type == 'Asset') {
                                                            $balance = round($debit - $credit, 2);
                                                            $prevYearbalance = round($prevYeardebit - $prevYearcredit, 2);

                                                            if ($balance < 0) {
                                                                $account->name .= ' (credit)';
                                                                $account->account_type = 'Liability';
                                                                $balance *= -1;
                                                            }
                                                            if ($prevYearbalance < 0) {
                                                                $account->name .= ' (credit)';
                                                                $account->account_type = 'Liability';
                                                                $prevYearbalance *= -1;
                                                            }
                                                        } elseif (in_array($account->account_type, ['Liability', 'Equity'], 1)) {
                                                            $balance = round($credit - $debit, 2);
                                                            $prevYearbalance = round($credit - $debit, 2);

                                                            if ($balance < 0 && $account->account_type == 'Liability') {
                                                                $account->name .= ' (debit)';
                                                                $account->account_type = 'Asset';
                                                                $balance *= -1;
                                                            }
                                                            if ($prevYearbalance < 0 && $account->account_type == 'Liability') {
                                                                $account->name .= ' (debit)';
                                                                $account->account_type = 'Asset';
                                                                $prevYearbalance *= -1;
                                                            }
                                                        }
                                                    @endphp
                                                    @if ($balance)
                                                        <!-- Equity -->
                                                        @if ($i == 1)
                                                            @if ($account->account_type == $type)
                                                                @php
                                                                    $ledger_balance += $balance;
                                                                    $prev_year_ledger_balance += $prevYearbalance;
                                                                    $j++;
                                                                @endphp
                                                                <tr>
                                                                    <td>{{ $j }}</td>
                                                                    <td>{{ $account->number }}</td>
                                                                    <td>{{ $account->name }}</td>
                                                                    <td>{{ numberFormat($balance) }}</td>
                                                                    <td>{{ numberFormat($prevYearbalance) }}</td>
                                                                </tr>
                                                            @else
                                                                <!-- P&L -->
                                                                @php
                                                                    if ($k == 1) {
                                                                        continue;
                                                                    }
                                                                @endphp
                                                                <tr>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td><i>Net Profit</i></td>
                                                                    <td>{{ numberFormat($net_profit) }}</td>
                                                                </tr>
                                                                @php
                                                                    $ledger_balance += $net_profit;
                                                                    $prev_year_ledger_balance += $net_profit;
                                                                    $k++;
                                                                @endphp
                                                            @endif
                                                        @elseif (in_array($i, [0, 2], 1) && $account->account_type == $type)
                                                            <!-- Asset or Liability -->
                                                            @php
                                                                $ledger_balance += $balance;
                                                                $prev_year_ledger_balance += $balance;
                                                                $j++;
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $j }}</td>
                                                                <td>{{ $account->number }}</td>
                                                                <td>{{ $account->name }}</td>
                                                                <td>{{ numberFormat($balance) }}</td>
                                                                <td>{{ numberFormat($prevYearbalance) }}</td>
                                                            </tr>
                                                        @endif
                                                    @endif
                                                @endforeach
                                                @php
                                                    $balance_cluster[] = compact('type', 'ledger_balance');
                                                @endphp
                                                <tr>
                                                    @for ($k = 0; $k < 3; $k++)
                                                        <td></td>
                                                    @endfor
                                                    <td>
                                                        <h3 class="text-xl-left">{{ numberFormat($ledger_balance) }}
                                                        </h3>
                                                    </td>
                                                    <td>
                                                        <h3 class="text-xl-left">
                                                            {{ numberFormat($prev_year_ledger_balance) }}
                                                        </h3>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    @else
                                        <!-- summary -->
                                        <h5 class="title {{ $bg_styles[$i] }} p-1 white">{{ $type }}
                                            <br><br>Asset = Equity + (Revenue - Expense) + Liability
                                        </h5>
                                        <table class="table table-striped table-sm">
                                            <tbody>
                                                @php
                                                    $asset_bal = $balance_cluster[0]['ledger_balance'];
                                                    $equity_bal = $balance_cluster[1]['ledger_balance'];
                                                    $liability_bal = $balance_cluster[2]['ledger_balance'];
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <h3>
                                                            {{ numberFormat($asset_bal) }}
                                                            = {{ numberFormat($equity_bal - $net_profit) }} +
                                                            ({{ numberFormat($net_profit) }}) +
                                                            {{ numberFormat($liability_bal) }} <br>
                                                            <span style="visibility: hidden;">{{ numberFormat($equity_bal + $liability_bal) }}</span>
                                                            = {{ numberFormat($equity_bal + $liability_bal) }}
                                                            @if (round($asset_bal) != round($equity_bal + $liability_bal))
                                                                <span class="text-danger h5">(Asset diff:
                                                                    {{ numberFormat($asset_bal - ($equity_bal + $liability_bal)) }})</span>
                                                            @endif
                                                        </h3>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </x-card.base>
    </main>

    <x-layouts.modal id="sendEmailModal" title="Send Balance Sheet via Mail" size="lg">
        <form class="row g-2" wire:submit.prevent="sendBalanceSheet">
            @foreach ($emails as $key => $email)
                <div class="col-12" key="key">
                    <x-form.input label="Email*" type="email" placeholder="Email Address" wire:model="emails.{{ $key }}" name="emails.{{ $key }}" />
                </div>
            @endforeach
            <div class="col-12">
                <x-action.button outline="1" text="Add Email" icon="fa-solid fa-plus" wire:click="addEmail" />
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Send" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>

</x-layouts.page>

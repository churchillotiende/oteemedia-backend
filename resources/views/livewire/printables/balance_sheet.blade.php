<html>

<head>
    <title>Balance Sheet</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
        }

        h5 {
            font-size: 1em;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bold;
            margin-bottom: .7em;
        }

        p {
            margin: 0pt;
        }

        table.items {
            border: 0.1mm solid #000000;
        }

        table {
            font-family: "Myriad Pro", "Myriad", "Liberation Sans", "Nimbus Sans L", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10pt;
        }

        td {
            vertical-align: top;
        }

        .items td {
            border-left: 0.1mm solid #000000;
            border-right: 0.1mm solid #000000;
        }

        table thead th {
            background-color: #BAD2FA;
            text-align: center;
            border: 0.1mm solid #000000;
            font-weight: normal;
        }

        .dotted td {
            border-bottom: dotted 1px black;
        }

        .dottedt th {
            border-bottom: dotted 1px black;
        }

        .footer {
            font-size: 9pt;
            text-align: center;
        }

        .table-items {
            font-size: 10pt;
            border-collapse: collapse;
            height: 700px;
            width: 100%;
        }

        .logo {
            width: 150px;
            height: auto;
        }
    </style>
</head>

<body>
    <livewire:reports.shared.print-header />
    <div class="title">
        <h4><b>BALANCE SHEET REPORT</b></h4>
    </div>

    @foreach (['Asset', 'Equity', 'Liability', 'Summary'] as $i => $type)
        <div class="card">
            <div class="card-content print_me">
                @if ($i < 3)
                    <h5>{{ $type }} Accounts</h5>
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
                            @endphp

                            @foreach ($accounts as $account)
                                @if (isset($accountTypeMap[$account->account_type]) && $accountTypeMap[$account->account_type] == $type)
                                    @php
                                        $balance = 0;
                                        $debit = 0;
                                        $prevYearbalance = 0;

                                        // Calculate debits and credits for current and previous years
                                        $debit = $account
                                            ->transactions()
                                            ->whereDate('transaction_date', '<=', $date)
                                            ->sum('debit');

                                        $prevYeardebit = $account
                                            ->transactions()
                                            ->whereDate('transaction_date', '<=', $oneYearPrev)
                                            ->sum('debit');
                                        $credit = $account
                                            ->transactions()
                                            ->whereDate('transaction_date', '<=', $date)
                                            ->sum('credit');
                                        $prevYearcredit = $account
                                            ->transactions()
                                            ->whereDate('transaction_date', '<=', $oneYearPrev)
                                            ->sum('credit');

                                        // Asset balance logic
                                        if ($accountTypeMap[$account->account_type] == 'Asset') {
                                            $balance = round($debit - $credit, 2); // Include opening balance in debit
                                            $prevYearbalance = round($prevYeardebit - $prevYearcredit, 2);
                                        } elseif (in_array($accountTypeMap[$account->account_type], ['Liability', 'Equity'], true)) {
                                            $balance = round($credit - $debit, 2); // Include opening balance in credit
                                            $prevYearbalance = round($credit - $debit, 2);
                                        }

                                        // Adjust balance if negative (flip for asset/liability categories)
                                        if ($balance < 0) {
                                            $account->name .= ' (credit)';
                                            $account->account_type = 'Accounts Payable';
                                            $balance *= -1;
                                        }
                                        if ($prevYearbalance < 0) {
                                            $account->name .= ' (credit)';
                                            $account->account_type = 'Accounts Payable';
                                            $prevYearbalance *= -1;
                                        }

                                        // Sum the balances
                                        if ($balance) {
                                            $ledger_balance += $balance;
                                            $prev_year_ledger_balance += $prevYearbalance;
                                            $j++;
                                        }
                                    @endphp

                                    <tr>
                                        <td>{{ $j }}</td>
                                        <td>{{ $account->number }}</td>
                                        <td>{{ $account->account_type }}</td>
                                        <td>{{ number_format($balance, 2) }}</td>
                                        <td>{{ number_format($prevYearbalance, 2) }}</td>
                                    </tr>
                                @endif
                            @endforeach

                            <tr>
                                <td colspan="3"><strong>Total</strong></td>
                                <td><strong>{{ number_format($ledger_balance, 2) }}</strong></td>
                                <td><strong>{{ number_format($prev_year_ledger_balance, 2) }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <!-- Summary -->
                    <h5>{{ $type }}<br><br>Asset = Equity + (Revenue - Expense) + Liability</h5>
                    <table class="table table-striped table-sm">
                        <tbody>
                            <tr>
                                <td>
                                    <h3>
                                        {{ number_format($asset_bal, 2) }}
                                        = {{ number_format($equity_bal - $net_profit, 2) }} +
                                        ({{ number_format($net_profit, 2) }}) +
                                        {{ number_format($liability_bal, 2) }} <br>
                                        <span style="visibility: hidden;">{{ number_format($equity_bal + $liability_bal) }}</span>
                                        = {{ number_format($equity_bal + $liability_bal) }}
                                        @if (round($asset_bal) != round($equity_bal + $liability_bal))
                                            <span class="text-danger h5">(Asset diff: {{ number_format($asset_bal - ($equity_bal + $liability_bal), 2) }})</span>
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

</body>

</html>

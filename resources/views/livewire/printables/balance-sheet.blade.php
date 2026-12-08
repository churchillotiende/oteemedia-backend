<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Balance Sheet</title>
</head>

<body>
    <h1>Balance Sheet as of {{ $date }}</h1>
    <h2>Net Profit: {{ $net_profit }}</h2>

    <table>
        <thead>
            <tr>
                <th>Account Type</th>
                <th>Account Name</th>
                <th>Debit</th>
                <th>Credit</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($accounts as $account)
                @php
                    $debit = $account->transactions()->sum('debit');
                    $credit = $account->transactions()->sum('credit');
                    $balance = $credit - $debit;
                @endphp
                <tr>
                    <td>{{ $account->account_type }}</td>
                    <td>{{ $account->name }}</td>
                    <td>{{ $debit }}</td>
                    <td>{{ $credit }}</td>
                    <td>{{ $balance }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>

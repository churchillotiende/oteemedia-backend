<!DOCTYPE html>
<html>

<head>
    <style>
        #customers {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #customers td,
        #customers th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #customers tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #customers tr:hover {
            background-color: #ddd;
        }

        #customers th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #ff9800;
            color: white;
        }
    </style>
</head>

<body>

    <h1>All Budgets</h1>

    <table id="customers">
        <tr>
            <th colspan="6">Name</th>
            <th colspan="6">Reference Number</th>
            <th colspan="6">Amount</th>
            <th colspan="6">Date</th>
        </tr>

        @foreach ($budgets as $item)
            <tr>
                <td colspan="6">{{ $item->project->name ? $item->project->name : 'Null' }}</td>
                <td colspan="6">
                    {{ $item->reference_number ? $item->reference_number : 'Null' }}
                </td>
                <td colspan="6">
                    {{ $item->amount ? $item->amount : 'Null' }}
                </td>
                <td colspan="6">{{ $item->date ? $item->date : 'Null' }}</td>
            </tr>
        @endforeach

    </table>

</body>

</html>

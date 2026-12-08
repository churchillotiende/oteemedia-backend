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
            background-color: #55ce63;
            color: white;
        }

        @page {
            size: landscape;
        }

        .logo {
            width: 150px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="container">
        <livewire:reports.shared.print-header />

        <div>
            <h4>ASSETS REPORT</h4>
        </div>

        <table id="customers">
            <tr>
                <th>Name</th>
                <th>Model Number</th>
                <th>Purchase Date</th>
                <th>Warranty End</th>
                <th>Purchase Amount</th>
            </tr>

            @foreach ($assets as $item)
                <tr>
                    <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">
                        {{ $item->name ? $item->name : 'Null' }}</td>
                    <td>
                        {{ $item->model ? $item->model : 'Null' }}
                    </td>
                    <td>
                        {{ $item->purchase_date ? $item->purchase_date : 'Null' }}
                    </td>
                    <td>{{ $item->warrenty_end_date ? $item->warrenty_end_date : 'Null' }}</td>
                    <td>{{ $item->purchase_amount ? $item->purchase_amount : 'Null' }}</td>
                </tr>
            @endforeach

        </table>
    </div>
</body>

</html>

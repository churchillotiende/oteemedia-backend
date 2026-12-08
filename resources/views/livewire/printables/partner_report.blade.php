<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            background-color: #fff;
            color: black;
            font-size: 11px;
        }

        table {
            border-collapse: collapse;
        }

        .td {
            padding-left: 4px;
            padding-right: 4px;
            padding-top: 4px;
            padding-bottom: 4px;
            border: 1px solid black;
        }

        .border-top {
            border-top: 1px solid black;
        }

        .border-left {
            border-left: 1px solid black;
        }

        .border-right {
            border-right: 1px solid black;
        }

        th {
            text-align: left;
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            padding-right: 10px;
            background-color: #233044;
            color: white;
        }

        .bx {
            border-left: 1px solid black;
            border-right: 1px solid black;
        }

        h1 {
            font-size: 16px;
            font-weight: bold;
        }

        h2 {
            font-size: 13px;
            font-weight: bold;
        }

        h3 {
            font-size: 11px;
            font-weight: bold;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 150px;
            height: auto;
        }

        .partner-details {
            margin-bottom: 20px;
        }

        .partner-details table {
            width: 100%;
            border-collapse: collapse;
        }

        .partner-details th,
        .partner-details td {
            padding: 8px;
            border: 1px solid #ccc;
        }

        .partner-details th {
            background-color: #55ce63;
            text-align: left;
        }

        .partner-details td {
            font-size: 14px;
        }

        .title {
            margin-bottom: 15px;
        }

        .logo {
            width: 150px;
            height: auto;
        }

        @page {
            size: landscape;
        }
    </style>
</head>

<body>
    <div class="container">
        <livewire:reports.shared.print-header />
        <div class="title">
            <h4>PARTNERS REPORT</h4>
        </div>
        <div class="partner-details">

            <table class="rounded-lg min-w-full">

                <tr>
                    <th colspan="6">Name</th>
                    <th colspan="6">Email</th>
                    <th colspan="6">Sub-Regional Node</th>
                    <th colspan="6">Country</th>
                    <th colspan="6">Join Date</th>
                </tr>

                @foreach ($partners as $item)
                    <tr>
                        <td colspan="6">{{ $item->name ? $item->name : 'Null' }}</td>
                        <td colspan="6">
                            {{ $item->email ? $item->email : 'Null' }}
                        </td>
                        <td colspan="6">
                            {{ $item->node ? $item->node : 'Null' }}
                        </td>
                        <td colspan="6">{{ $item->country ? $item->country : 'Null' }}</td>
                        <td colspan="6">{{ $item->created_at ? $item->created_at : 'Null' }}</td>
                    </tr>
                @endforeach

            </table>
        </div>
    </div>

</body>

</html>

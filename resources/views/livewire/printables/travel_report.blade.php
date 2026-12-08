<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel List Report</title>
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
            background-color: #699834;
            color: white;
        }

        @page {
            size: landscape;
        }
    </style>
</head>

<body>

    <h1>Travel List</h1>

    <table id="customers">
        <tr>
            <th colspan="6">Email</th>
            <th colspan="6">Project Name</th>
            <th colspan="6">Destination</th>
            <th colspan="6">Travel Date</th>
            <th colspan="6">Approval Date</th>
            <th colspan="6">Status</th>
        </tr>

        @foreach ($travels as $item)
            <tr>
                <td colspan="6">{{ $item->email ? $item->email : 'Null' }}</td>
                <td colspan="6">
                    {{ $item->project?->name ? $item->project?->name : 'Null' }}
                </td>
                <td colspan="6">
                    {{ $item->visited_party ? $item->visited_party : 'Null' }}
                </td>
                <td colspan="6">{{ $item->travel_date ? $item->travel_date : 'Null' }}</td>
                <td colspan="6">{{ $item->approval_date ? $item->approval_date : 'Null' }}</td>
                <td colspan="6">{{ $item->status ? $item->status : 'Null' }}</td>
            </tr>
        @endforeach

    </table>

</body>

</html>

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

    <h1>All Milestones</h1>

    <table id="customers">
        <tr>
            <th colspan="6">Name</th>
            <th colspan="6">Description</th>
            <th colspan="6">Project</th>
            <th colspan="6">Start Date</th>
            <th colspan="6">End Date</th>
        </tr>

        @foreach ($milestones as $item)
            <tr>
                <td colspan="6">{{ $item->name ? $item->name : 'Null' }}</td>
                <td colspan="6">
                    {{ $item->description ? $item->description : 'Null' }}
                </td>
                <td colspan="6">
                    {{ $item->project->name ? $item->project->name : 'Null' }}
                </td>
                <td colspan="6">{{ $item->start_date ? $item->start_date : 'Null' }}</td>
                <td colspan="6">{{ $item->end_date ? $item->end_date : 'Null' }}</td>
            </tr>
        @endforeach

    </table>

</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <style>
        #tasks {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #tasks td,
        #tasks th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #tasks tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #tasks tr:hover {
            background-color: #ddd;
        }

        #tasks th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #55ce63;
            color: white;
        }

        @page {
            size: landscape;
        }

        ;

        title {
            margin-bottom: 15px;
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
        <div class="title">
            TASKS REPORT
        </div>

        <table id="tasks">
            <tr>
                <th>PROJECT NAME</th>
                <th>TASK NAME</th>
                <th>DESCRIPTION</th>
                <th>STATUS</th>
                <th>CREATED AT</th>
            </tr>

            @foreach ($tasks as $item)
                <tr>
                    <td>{{ $item->project->name ? $item->project->name : 'Null' }}</td>
                    <td>
                        {{ $item->name ? $item->name : 'Null' }}
                    </td>
                    <td>
                        {{ $item->description ? $item->description : 'Null' }}
                    </td>
                    <td>{{ $item->status ? $item->status : 'Null' }}</td>
                    <td>{{ $item->created_at ? $item->created_at : 'Null' }}</td>
                </tr>
            @endforeach

        </table>

    </div>
</body>

</html>

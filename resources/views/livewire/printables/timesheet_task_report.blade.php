<!DOCTYPE html>
<html>

<head>
    <style>
        #individual_timesheet_report {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #individual_timesheet_report td,
        #individual_timesheet_report th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #individual_timesheet_report tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #individual_timesheet_report tr:hover {
            background-color: #ddd;
        }

        #individual_timesheet_report th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #55ce63;
            color: white;
        }

        .logo {
            width: 150px;
            height: auto;
        }

        .title {
            margin-bottom: 10px;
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
            INDIVIDUAL'S TIMESHEET REPORT ON A PROJECT
        </div>

        <table id="individual_timesheet_report">
            <tr>
                <th>Project Name</th>
                <th>Task Name</th>
                <th>Total Time Spent</th>
            </tr>

            @foreach ($tasks as $item)
                <tr>
                    <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{{ $item['project_name'] }}</td>
                    <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">
                        {{ $item['task_name'] }}
                    </td>
                    <td>
                        {{ $item['duration'] }}
                    </td>

                </tr>
            @endforeach

        </table>
    </div>

</body>

</html>

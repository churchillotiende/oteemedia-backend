<!DOCTYPE html>
<html>

<head>
    <style>
        #timesheet {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        #timesheet td,
        #timesheet th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #timesheet tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #timesheet tr:hover {
            background-color: #ddd;
        }

        #timesheet th {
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

        @page {
            size: landscape;
        }
    </style>
</head>

<body>
    <div class="container">
        <livewire:reports.shared.print-header />
        <div>
            <h4>EMPLOYEES TIMESHEET REPORT</h4>
        </div>

        <table id="timesheet">
            <tr>
                <th>Employee Name</th>
                <th>Project Name</th>
                <th>Total Time Spent</th>
            </tr>

            @foreach ($timesheet->groupBy('user_name') as $userName => $projects)
                @foreach ($projects as $index => $project)
                    <tr>
                        @if ($index === 0)
                            <td rowspan="{{ $projects->count() }}">{{ $userName }}</td>
                        @endif
                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">
                            {{ $project['project_name'] }}
                        </td>
                        @php
                            $hours = floor($project['total_duration'] / 60);
                            $minutes = $project['total_duration'] % 60;
                        @endphp

                        <td>{{ $hours }}h {{ str_pad($minutes, 2, '0', STR_PAD_LEFT) }}m </td>

                    </tr>
                @endforeach
            @endforeach

        </table>
    </div>

</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ACTIVE EMPLOYEES REPORT</title>
</head>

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

    .employee-details {
        margin-bottom: 20px;
    }

    .employee-details table {
        width: 100%;
        border-collapse: collapse;
    }

    .employee-details th,
    .employee-details td {
        padding: 8px;
        border: 1px solid #ccc;
    }

    .employee-details th {
        background-color: #55ce63;
        text-align: left;
    }

    .employee-details td {
        font-size: 14px;
    }

    .title {
        margin-bottom: 15px;
    }

    .logo {
        width: 150px;
        height: auto;
    }
</style>

<body>
    <div class="container">
        <livewire:reports.shared.print-header />
        <div class="title">
            <h4>ACTIVE EMPLOYEES</h4>
        </div>
        <div class="employee-details">
            <table class="rounded-lg min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="th-primary">
                            EMP ID
                        </th>
                        <th scope="col" class="th-primary">
                            NAME
                        </th>
                        <th scope="col" class="th-primary">
                            EMAIL
                        </th>

                        <th scope="col" class="th-primary">
                            PHONE NUMBER
                        </th>
                        <th scope="col" class="th-primary">
                            GENDER
                        </th>
                        <th scope="col" class="th-primary">
                            DEPARTMENT
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $data)
                        <tr class="bg-white border-b">
                            <td>
                                {{ $data->emp_id }}
                            </td>
                            <td>
                                {{ $data?->name }}
                            </td>
                            <td>
                                {{ $data->email }}
                            </td>
                            <td>
                                {{ $data->phone }}
                            </td>

                            <td>
                                {{ $data->gender?->name }}
                            </td>

                            <td>
                                {{ $data->department?->name }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</body>

</html>

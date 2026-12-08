<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Salary Advance Report</title>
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
</style>

<body>
    <div class="container">
        <div class="header">
            <img src="{{ public_path($saved_print_logo) }}" alt="Logo" class="logo">
            <h2 class="title">AFRICAN BIODIVERSITY NETWORK</h2>
            <h2 class="title">SALARY ADVANCES</h2>
        </div>
        <div class="employee-details">

            <table class="rounded-lg min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="th-primary">
                            EMPLOYEE ID
                        </th>
                        <th scope="col" class="th-primary">
                            EMPLOYEE NAME
                        </th>
                        <th scope="col" class="th-primary">
                            AMOUNT
                        </th>
                        <th scope="col" class="th-primary">
                            APPLICANT COMMENT
                        </th>
                        <th scope="col" class="th-primary">
                            FIRST APPROVER COMMENT
                        </th>
                        <th scope="col" class="th-primary">
                            FINAL APPROVER COMMENT
                        </th>
                        <th scope="col" class="th-primary">
                            STATUS
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($advances as $key => $data)
                        <tr class="bg-white border-b">
                            <td class="py-3 px-6 text-lg font-medium text-gray-900 whitespace-nowrap">
                                {{ $data->emp_id }}
                            </td>
                            <td class="td-link">
                                {{ $data->name }}
                            </td>
                            <td class="py-3 px-6 text-lg whitespace-nowrap">
                                {{ $data->amount }}

                            </td>
                            <td class="py-3 px-6 text-lg whitespace-nowrap">
                                {{ $data->applicants_comment }}
                            </td>
                            <td class="py-3 px-6 text-sm whitespace-nowrap">
                                {{ $data->first_approver_comment }}
                            </td>
                            <td class="py-3 px-6 text-lg whitespace-nowrap">
                                {{ $data->final_approver_comment }}
                            </td>
                            <td class="py-3 px-6 text-lg whitespace-nowrap">
                                {{ $data->status }}
                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</body>

</html>

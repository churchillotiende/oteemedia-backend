<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inventory Sales Report</title>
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
</style>

<body>
    <h1 class="text-center">
        Reports
    </h1>
    <h2>
        Salaries Reports
    </h2>

    <table class="rounded-lg min-w-full">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="th-primary">
                    Employee ID
                </th>
                <th scope="col" class="th-primary">
                    NAME
                </th>
                <th scope="col" class="th-primary">
                    BASIC SALARY
                </th>

                <th scope="col" class="th-primary">
                    PAYEE AMOUNT
                </th>

                <th scope="col" class="th-primary">
                    GROSS SALARY
                </th>
                <th scope="col" class="th-primary">
                    NET SALARY
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($salaries as $data)
                <tr class="bg-white border-b">
                    <td class="py-3 px-6 text-sm font-medium text-gray-900 whitespace-nowrap">
                        {{ $data->emp_id }}
                    </td>
                    <td class="td-link">
                        {{ $data->employee_name }}
                    </td>
                    <td class="py-3 px-6 text-sm whitespace-nowrap">
                        {{ $data->basic_salary }}

                    </td>

                    <td class="py-3 px-6 text-sm whitespace-nowrap">
                        {{ $data->payee_amount }}
                    </td>
                    <td class="py-3 px-6 text-sm whitespace-nowrap">
                        {{ $data->gross_salary }}
                    </td>
                    <td class="py-3 px-6 text-sm whitespace-nowrap text-right">
                        {{-- {{ $total }} --}}
                        {{ $data->net_pay }}
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
</body>

</html>

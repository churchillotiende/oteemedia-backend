{{-- Totals on Grant Amount --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GRANTS</title>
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

    .grant-details {
        margin-bottom: 20px;
    }

    .grant-details table {
        width: 100%;
        border-collapse: collapse;
    }

    .grant-details th,
    .grant-details td {
        padding: 8px;
        border: 1px solid #ccc;
    }

    .grant-details th {
        background-color: #55ce63;
        text-align: left;
    }

    .grant-details td {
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
            <h4>GRANTS REPORT</h4>
        </div>
        <div class="grant-details">
            <table class="rounded-lg min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="th-primary">
                            REFERENCE NUMBER
                        </th>
                        <th scope="col" class="th-primary">
                            DONOR
                        </th>
                        <th scope="col" class="th-primary">
                            AMOUNT
                        </th>

                        <th scope="col" class="th-primary">
                            PROJECT
                        </th>
                        <th scope="col" class="th-primary">
                            DATE
                        </th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($grants as $grant)
                        <tr class="bg-white border-b">
                            <td>
                                {{ $grant->reference_number }}
                            </td>
                            <td>
                                {{ $grant?->donor?->name }}
                            </td>
                            <td>
                                {{ $grant->amount }}
                            </td>
                            <td>
                                {{ $grant->project?->name }}
                            </td>

                            <td>
                                {{ $grant->date }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
</body>

</html>

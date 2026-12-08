<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>INVOICE PAYMENT</title>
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

    .payment-detail {
        margin-bottom: 20px;
    }

    .payment-detail table {
        width: 100%;
        border-collapse: collapse;
    }

    .payment-detail th,
    .payment-detail td {
        padding: 8px;
        border: 1px solid #ccc;
    }

    .payment-detail th {
        background-color: #55ce63;
        text-align: left;
    }

    .payment-detail td {
        font-size: 14px;
    }
</style>

<body>
    <div class="container">
        <livewire:reports.shared.print-header />
        <div class="title">
            <h4>INVOICE PAYMENT REPORT</h4>
        </div>
        <div class="payment-detail">

            <table class="rounded-lg min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="th-primary">
                            REFERENCE NUMBER
                        </th>
                        <th scope="col" class="th-primary">
                            PAYMENT DATE
                        </th>
                        <th scope="col" class="th-primary">
                            PAYMENT METHOD
                        </th>
                        <th scope="col" class="th-primary">
                            TOTAL AMOUNT
                        </th>
                        <th scope="col" class="th-primary">
                            WITHHELD AMOUNT
                        </th>
                        <th scope="col" class="th-primary">
                            AMOUNT PAID
                        </th>
                        <th scope="col" class="th-primary">
                            NOTES
                        </th>
                    </tr>
                </thead>
                <tbody>                    
                        <tr class="bg-white border-b">
                            <td class="py-3 px-6 text-lg font-medium text-gray-900 whitespace-nowrap">
                                {{ $payment?->reference_number }}
                            </td>
                            <td class="td-link">
                                {{ $payment?->payment_date }}
                            </td>
                            <td class="td-link">
                                {{ $payment?->payment_method }}
                            </td>
                            <td class="py-3 px-6 text-lg whitespace-nowrap">
                                {{ $payment?->amount }}

                            </td>
                            <td class="py-3 px-6 text-lg whitespace-nowrap">
                                {{ $payment?->withholding_tax }}
                            </td>
                            <td class="py-3 px-6 text-sm whitespace-nowrap">
                                {{ $payment?->amount_paid }}
                            </td>
                            <td class="py-3 px-6 text-lg whitespace-nowrap">
                                {{ $payment?->notes }}
                            </td>
                        </tr>                    
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>

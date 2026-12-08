{{-- Bank Details should be from the supplier details --}}
<html>

<head>
    <title>Payment Voucher</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
        }

        table {
            font-family: "Myriad Pro", "Myriad", "Liberation Sans", "Nimbus Sans L", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10pt;
        }

        table thead td {
            background-color: #BAD2FA;
            text-align: center;
            border: 0.1mm solid black;
            font-variant: small-caps;
        }

        td {
            vertical-align: top;
        }

        .bullets {
            width: 8px;
        }

        .items {
            border-bottom: 0.1mm solid black;
            font-size: 10pt;
            border-collapse: collapse;
            width: 100%;
            font-family: sans-serif;
        }

        .items td {
            border-left: 0.1mm solid black;
            border-right: 0.1mm solid black;
        }

        .align-r {
            text-align: right;
        }

        .align-c {
            text-align: center;
        }

        .bd {
            border: 1px solid black;
        }

        .bd-t {
            border-top: 1px solid
        }

        .ref {
            width: 100%;
            font-family: serif;
            font-size: 10pt;
            border-collapse: collapse;
        }

        .ref tr td {
            border: 0.1mm solid #888888;
        }

        .ref tr:nth-child(2) td {
            width: 50%;
        }

        .customer-dt {
            width: 100%;
            font-family: serif;
            font-size: 10pt;
        }

        .customer-dt tr td:nth-child(1) {
            border: 0.1mm solid #888888;
        }

        .customer-dt tr td:nth-child(3) {
            border: 0.1mm solid #888888;
        }

        .customer-dt-title {
            font-size: 7pt;
            color: #555555;
            font-family: sans;
        }

        .doc-title-td {
            text-align: center;
            width: 100%;
        }

        .doc-title {
            font-size: 15pt;
            color: #0f4d9b;
        }

        .doc-table {
            font-size: 10pt;
            margin-top: 5px;
            width: 100%;
        }

        .header-table {
            width: 100%;
            border-bottom: 0.8mm solid #0f4d9b;
        }

        .header-table tr td:first-child {
            color: #0f4d9b;
            font-size: 9pt;
            width: 100%;
        }

        .address {
            color: #0f4d9b;
            font-size: 10pt;
            width: 40%;
            text-align: right;
        }

        .header-table-text {
            color: #0f4d9b;
            font-size: 9pt;
            margin: 0;
        }

        .logo {
            width: 150px;
            height: auto;
        }

        .header-table-child {
            color: #0f4d9b;
            font-size: 8pt;
        }

        .header-table-child tr:nth-child(2) td {
            font-size: 9pt;
            padding-left: 50px;
        }

        .footer {
            font-size: 9pt;
            text-align: center;
        }

        .payable-to {
            margin-bottom: 40px;
        }

        .signatories-table {
            margin-top: 40px;
            width: 100%;
            font-family: serif;
            font-size: 10pt;
        }

        .signatories-table td {
            padding: 10px;
            border: 0.1mm solid black;
        }

        .stamp {
            height: 100px;
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <htmlpagefooter name="myfooter">
        <div class="footer">
            {{-- Page {PAGENO} of {nb} --}}
        </div>
    </htmlpagefooter>
    <sethtmlpagefooter name="myfooter" value="on" />
    @php
        $dir_sep = DIRECTORY_SEPARATOR;
    @endphp
    <table class="header-table">
        <livewire:reports.shared.print-header />
        <div class="payable-to">
            <p>Date: {{ Date::today() }} </p>
            <p>Voucher NO: VN0{{ $payment->id }}</p>
            <p>Payable To: {{ $invoice->supplier?->name_on_cheque ?? '-' }} &nbsp;&nbsp;</p>
            <p>Bank :{{ $invoice?->supplier?->bank?->name }} {{ $invoice?->supplier?->bank?->branch?->name }}</p>
            <p>Account Name :{{ $invoice?->supplier?->account_name }}</p>
            <p>Account Number :{{ $invoice?->supplier?->account_number }}</p>
        </div>

    </table>
    <table class="doc-table">
        <tr>
            <td class="doc-title-td">
                <span class='doc-title'>
                    <b>PAYMENT VOUCHER</b>
                </span>
            </td>
        </tr>
    </table><br>

    <table class="items" cellpadding="8">
        <thead>
            <tr>
                <td width="10%">SERIAL No.</td>
                <td width="50%">PARTICULARS</td>
                <td width="10%">PAYMENT MODE</td>
                <td width="15%">AMOUNT </td>
            </tr>
        </thead>
        <tbody>

            <tr>
                <td>{{ $payment->reference_number }}</td>
                <td>{{ $invoice?->reference_number }}</td>
                <td>{{ $payment->payment_method }}</td>
                <td>{{ $payment->amount_paid }}</td>
            </tr>
        </tbody>
    </table>

    <table class="customer-dt" cellpadding="10">

        <tr>
            {{-- <td width="35%"> --}}
        <tr>
            <td class="bd align-r">Sub Total:</td>
            <td class="bd align-r">{{ $payment->amount_paid }}</td>
        </tr>
        <tr>
            <td class="bd align-r"><b>Tax</b> {{ $invoice?->tax }}%</td>
            <td class="bd align-r">{{ $payment->withholding_tax }}</td>
        </tr>
        <tr>
            <td class="bd align-r"><b>Grand Total:</b></td>
            <td class="bd align-r">{{ $payment->amount_paid }}</td>
        </tr>
        </td>
        <td width="60%">
            <b>Terms: </b> {{ $invoice?->terms }}<br>
            <b>Cash / Cheque Number</b>
        </td>
        </td>
        </tr>

    </table>
    <!-- Signatories Section -->
    <table class="signatories-table" cellpadding="10">
        <tr>
            <td><strong>Prepared By:</strong><br><br><br></td>
            <td><strong>Checked By:</strong><br><br><br></td>
            <td><strong>Approved By:</strong><br><br><br></td>
            <td class="stamp">Stamp Area</td>
        </tr>
    </table>
</body>

</html>

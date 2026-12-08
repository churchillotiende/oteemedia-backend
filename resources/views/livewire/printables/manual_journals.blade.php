<html>

<head>
    <title>
        Journal Entries
    </title>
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
            width: 60%;
            text-align: left;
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
    </style>
</head>

<body>
    {{-- <htmlpagefooter name="myfooter">
        <div class="footer">
            Page {PAGENO} of {nb}
        </div>
    </htmlpagefooter>
    <sethtmlpagefooter name="myfooter" value="on" /> --}}
    <table class="customer-dt" cellpadding="10">
        <tr>
            {{-- <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(url('assets/logos/logo-color.png'))) }}"
                    alt="OteeLabs"> --}}
            {{-- <img src="data:{{ url('assets/logos/logo-color.png') }};base64,'.$base64String.' " alt="OteeLabs"
                    style="width: 9rem; height: 9rem; object-fit: contain;" /> --}}
            {{-- <span class="customer-dt-title">SHIPPING DETAILS:</span><br><br> --}}
            {{-- <b>Company :</b> OteeLabs<br><br>
            <b>Address :</b> 600 THIKA<br>
            <b>Email :</b> oteelabs@oteelabs.org<br>
            <b>Phone :</b> 0700560440<br> --}}

        </tr>
        {{-- <tr>
            <td width="50%">
                <img src="{{ 'data:image/png;base64,' . base64_encode(file_get_contents(url('assets/logos/logo-color.png'))) }}"
                    alt="OteeLabs">
                <img src="data:{{ url('assets/logos/logo-color.png') }};base64,'.$base64String.' " alt="OteeLabs"
                    style="width: 9rem; height: 9rem; object-fit: contain;" />
            </td>
            <td width="5%">&nbsp;</td>
            <td width="45%">
                <span class="customer-dt-title">SHIPPING DETAILS:</span><br><br>
                <b>Company :</b> OteeLabs<br><br>
                <b>Address :</b> 600 THIKA<br>
                <b>Email :</b> oteelabs@oteelabs.org<br>
                <b>Phone :</b> 0700560440<br>

            </td>
        </tr> --}}
    </table><br>
    <table class="doc-table">
        <tr>
            <td class="doc-title-td">
                <span class='doc-title'>
                    <b>Journal Entries</b>
                </span>
            </td>
        </tr>
    </table><br>
    {{-- <table class="customer-dt" cellpadding="10">
        <tr>
            <td width="50%">
                <span class="customer-dt-title">SUPPLIER DETAILS:</span><br><br>
                <b>Dated :</b> {{ $purchaseOrder->order_date }}<br><br>
                <b>Name :</b> {{ $purchaseOrder->supplier->name }}<br>
                <b>Address :</b> P.O Box {{ $purchaseOrder->supplier->address }}<br>
                <b>Email :</b> {{ $purchaseOrder->supplier->email }}<br>
                <b>Cell :</b> {{ $purchaseOrder->supplier->phone_number }}
            </td>
            <td width="5%">&nbsp;</td>
            <td width="45%">
                <span class="customer-dt-title">REFERENCE:</span><br><br>
                <b>PO Number :</b> {{ $purchaseOrder->reference_no }}<br><br>
                <b>Tax :</b> {{ $purchaseOrder->tax }}%<br>
                <b>Tax Type :</b> {{ $purchaseOrder->tax_type }}%<br>
            </td>
        </tr>
    </table><br> --}}
    {{-- @if ($purchaseOrder->notes)
        <table class="ref" cellpadding="10">
            <tr>
                <td colspan="2">Subject : <b>{{ $purchaseOrder->notes }}</b></td>
            </tr>
        </table>
    @endif --}}
    <br>
    <table class="items" cellpadding="8">
        <thead>
            <tr>
                <td width="10%">No.</td>
                <td width="30%">Reference Number</td>
                <td width="20%">Date</td>
                <td width="20%">Debit</td>
                <td width="20%">Credit</td>

            </tr>
        </thead>
        <tbody>
            @foreach ($manualJournals as $i => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->reference_number }}</td>
                    <td class="align-c">{{ $item->date }}</td>
                    <td class="align-c">{{ $item->total_debit }}</td>
                    <td class="align-r">{{ $item->total_credit }}</td>
                </tr>
            @endforeach

        </tbody>
    </table>
    <br>
    <table class="items" cellpadding="8">
        <tbody>
            <tr>
                <td colspan="4" class="bd-t" rowspan="2"></td>
                <td class="bd align-r">Credit:</td>
                <td class="bd align-r">{{ $totalDebit }}</td>
            </tr>
            <tr>
                <td class="align-r">Debit:</td>
                <td class="align-r">{{ $totalCredit }}</td>
            </tr>
            {{-- <tr>
                <td colspan="4">
                </td>
                <td class="bd align-r"><b>Grand Total:</b></td>
                <td class="bd align-r">{{ $purchaseOrder->total_amount }}</td>
            </tr> --}}
        </tbody>
    </table>
</body>

</html>

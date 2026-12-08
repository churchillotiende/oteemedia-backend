<html>

<head>
    <title>
        Debit Note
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

        .logo {
            width: 150px;
            height: auto;
        }
    </style>
</head>

{{-- <head>
    <title>DEBIT NOTE</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
        }

        p {
            margin: 0pt;
        }

        table {
            font-family: "Myriad Pro", "Myriad", "Liberation Sans", "Nimbus Sans L", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 10pt;
        }

        table.items {
            border: 0.1mm solid #000000;
        }

        td {
            vertical-align: top;
        }

        table thead th {
            background-color: #BAD2FA;
            text-align: center;
            border: 0.1mm solid #000000;
            font-weight: normal;
        }

        .items td {
            border-left: 0.1mm solid #000000;
            border-right: 0.1mm solid #000000;
        }

        .items td.mytotalss {
            text-align: left;
        }

        .items td.totalss {
            text-align: right;
        }

        .items td.cost {
            text-align: center;
        }

        .dotted td {
            border-bottom: none;
        }

        .dottedt th {
            border-bottom: dotted 1px black;
        }

        h5 {
            text-decoration: underline;
            font-size: 1em;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bold;
        }

        h5 span {
            text-decoration: none;
        }

        .footer {
            font-size: 9pt;
            text-align: center;
        }

        .items-table {
            font-size: 10pt;
            border-collapse: collapse;
            height: 700px;
            width: 100%;
        }
    </style>
</head> --}}

<body>
    {{-- <htmlpagefooter name="myfooter">
        <div class="footer">Page {PAGENO} of {nb}</div>
    </htmlpagefooter> --}}
    <sethtmlpagefooter name="myfooter" value="on" />

    {{-- <table width="100%" style="border-bottom: 0.8mm solid #0f4d9b;">
        <tr>
            <td width="60%" align="left" style="color:#0f4d9b;font-size:8pt;">
                <img src="{{ Storage::disk('public')->url('app/public/img/company/ico/logo.jpg') }}"
                    style="width:350px;" /><br><span style="color:#0f4d9b;font-size:9pt;"> Supply, Installation,
                    Maintenance & Repair of:</span><br>
                <img src="{{ Storage::disk('public')->url('app/public/img/company/ico/bullets.png') }}"
                    style="width:8px;" /> Air Conditioners & Refrigerators
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <img
                    src="{{ Storage::disk('public')->url('app/public/img/company/ico/bullets.png') }}"
                    style="width:8px;margin-left:6px;" /> Laboratory Fume Cupboards <br>
                <img src="{{ Storage::disk('public')->url('app/public/img/company/ico/bullets.png') }}"
                    style="width:8px;" /> Coldrooms &
                Chillers&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <img
                    src="{{ Storage::disk('public')->url('app/public/img/company/ico/bullets.png') }}"
                    style="width:8px;margin-left:62px;" /> Steam Bath and Saunas<br>
                <img src="{{ Storage::disk('public')->url('app/public/img/company/ico/bullets.png') }}"
                    style="width:8px;" /> Mechanical Ventilation Systems
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <img
                    src="{{ Storage::disk('public')->url('app/public/img/company/ico/bullets.png') }}"
                    style="width:8px; " /> Raised Floors / Access Panels <br> <br>
                <span
                    style="color:#0f4d9b;font-size:9pt;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;...&nbsp;&nbsp;&nbsp;and
                    General Suppliers</span>
            </td>
            <td width="40%" align="right" style="color:#0f4d9b;font-size:10pt; ">
                <br><br>
                Lean Aircons Building, Opp NextGen Mall<br>
                Mombasa Road, Nairobi - Kenya<br>
                P.O Box 36082 - 00200.<br>
                Cell : +254 732 345 393, +254 713 773 333<br>
                info@leanventures.co.ke<br>
                leannventures@gmail.com
            </td>
        </tr>
    </table> --}}

    <livewire:reports.shared.print-header />
    
    <table width="100%" style="font-size: 10pt;margin-top:5px;">
        <tr>
            <td style="text-align: center;" width="100%" class="headerData">
                <span style="font-size:15pt; color:#0f4d9b; text-transform:uppercase;"><b>DEBIT NOTE</b></span>
            </td>
        </tr>
    </table><br>
    <table width="100%" style="font-family: serif;font-size:10pt;" cellpadding="10">
        <tr>
            <td width="50%" style="border: 0.1mm solid #888888; "><span
                    style="font-size: 7pt; color: #555555; font-family: sans;">BILL TO:</span><br><br>
                <b>Supplier Name : </b>{{ $debitNote->supplier->name }}<br>
                <b>Supplier Tax Pin : </b>{{ $debitNote->supplier?->tax_id }}<br>
                <b>Address : </b>{{ $debitNote->supplier?->address }}<br>
                <b>Email : </b>{{ $debitNote->supplier?->email }}<br>
                <b>Cell : </b> {{ $debitNote->supplier?->phone_number }}<br>
            <td width="5%">&nbsp;</td>
            <td width="45%" style="border: 0.1mm solid #888888;">
                <span style="font-size: 7pt; color: #555555; font-family: sans;">REFERENCE DETAILS:</span><br><br>
                <b>Debit Note No : </b> {{ $debitNote->reference_number }}<br><br>
                <b>Date : </b>{{ $debitNote->date }}<br>
                {{-- <b>KRA Pin :</b> P051516705D<br> --}}
                <b>Invoice No : </b>{{ $debitNote->invoice->reference_number }} <br>
                <b>Invoice Amount :</b>{{ $debitNote->invoice->total }}<br>
                <b>Tax Type: </b>{{ $debitNote->tax_type }}<br>
            </td>
        </tr>
    </table><br>
    <table class="items" cellpadding="8">
        <thead>
            <tr>
                <td width="8%">No.</td>
                <td width="42%">ITEM DESCRIPTION</td>
                <td width="10%">QTY</td>
                {{-- <td width="10%">UoM</td> --}}
                <td width="20%">UNIT PRICE</td>
                <td width="20%">AMOUNT</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->item }}</td>
                    <td class="align-c">{{ +$item->quantity }}</td>
                    {{-- <td class="align-c">{{ $item->uom }}</td> --}}
                    <td class="align-r">{{ $item->rate }}</td>
                    <td class="align-r">{{ $item->quantity * $item->rate }}</td>
                </tr>
            @endforeach

        </tbody>
    </table>
    <br>
    <br>
    <table class="items" cellpadding="8">
        <tbody>
            <tr>
                <td colspan="4" class="bd-t" rowspan="2"></td>
                <td class="bd align-r">Sub Total:</td>
                <td class="bd align-r">{{ $debitNote->sub_total }}</td>
            </tr>
            <tr>
                <td class="align-r">Tax {{ $debitNote->tax ? $debitNote->tax . '%' : 'Off' }}</td>
                <td class="align-r">{{ $debitNote->total_tax }}</td>
            </tr>
            <tr>
                <td colspan="4">
                </td>
                <td class="bd align-r"><b>Grand Total:</b></td>
                <td class="bd align-r">{{ $debitNote->total }}</td>
            </tr>
        </tbody>
    </table>
    <br>
</body>

</html>

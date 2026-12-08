{{-- Bank Details should be from the supplier details --}}
<html>

<head>
    <title>Invoice</title>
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
    </table>
    <table class="doc-table">
        <tr>
            <td class="doc-title-td">
                <span class='doc-title'>
                    <b>INVOICE</b>
                </span>
            </td>
        </tr>
    </table><br>
    <table class="customer-dt" cellpadding="10">
        <tr>
            <td width="50%">
                <span class="customer-dt-title">SUPPLIER DETAILS:</span><br><br>
                <b>Supplier Name :</b> {{ $invoice->supplier->name }}<br>
                <b>Supplier Tax Pin : </b>{{ $invoice->supplier->tax_pin }}<br>
                <b>Address :</b> {{ $invoice->supplier->address }}<br>
                <b>Email :</b> {{ $invoice->supplier->email }}<br>
                <b>Cell :</b> {{ $invoice->supplier->phone_number }}<br>
            </td>
            <td width="5%">&nbsp;</td>
            <td width="45%">
                <span class="customer-dt-title">REFERENCE DETAILS:</span><br><br>
                <b>Invoice No :</b> {{ $invoice->reference_number }}<br>
                <b>Date :</b> {{ $invoice->invoice_date }}<br>
                <b>Overdue after :</b>
                {{ $invoice->credit_period ? $invoice->credit_period . ' days' : 'On Receipt' }}<br>
                <b>Tax Type :</b> {{ $invoice->tax_type }}<br>
                {{-- <b>CU Invoice No :</b> {{ $resource->cu_invoice_no }}<br> --}}
                {{-- @php
                    if ($resource->etr_url) {
                        parse_str(parse_url($resource->etr_url, PHP_URL_QUERY), $params);
                        $invoice_no = $params['invoiceNo'];
                        echo '<b>ETR Invoice No :</b> ' . $invoice_no;
                    }
                @endphp --}}
            </td>
        </tr>
    </table><br>

    @if ($invoice->title)
        <table class="ref" cellpadding="10">
            <tr>
                <td colspan="2">Ref : <b>{{ $invoice->title }}</b></td>
            </tr>
        </table><br>
    @endif

    <table class="items" cellpadding="8">
        <thead>
            <tr>
                <td width="10%">No.</td>
                <td width="50%">ITEM</td>
                <td width="10%">QTY</td>
                <td width="15%">UNIT PRICE</td>
                <td width="15%">AMOUNT ({{ $invoice->currency }})</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $k => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->item }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->rate }}</td>
                    <td>{{ $item->amount }}</td>
                </tr>
            @endforeach

        </tbody>
    </table>

    <table class="customer-dt" cellpadding="10">

        <tr>
            {{-- <td width="35%"> --}}
        <tr>
            <td class="bd align-r">Sub Total:</td>
            <td class="bd align-r">{{ $invoice->subtotal }}</td>
        </tr>
        <tr>
            <td class="bd align-r">Tax:{{ $invoice->tax }} %</td>
            <td class="bd align-r">{{ $invoice->tax_amount }}</td>
        </tr>
        <tr>
            <td class="bd align-r"><b>Grand Total:</b></td>
            <td class="bd align-r">{{ $invoice->total }}</td>
        </tr>
        </td>
        <td width="60%">
            @if ($invoice->bank_account_id)
                <span class="customer-dt-title">BANK DETAILS:</span><br>
                <b>Account Name :</b> {{ $invoice->supplier?->account_name }}<br>
                <b>Account Number :</b> {{ $invoice->supplier?->account_number }}<br>
                <b>Bank :</b> {{ $invoice->supplier?->bank?->name }} &nbsp;&nbsp;<b>Branch :</b>
                {{ $invoice->supplier?->branch?->branch_name }} <br>
                <b>Currency :</b> {{ $invoice->currency }}
                {{-- &nbsp;&nbsp;<b>Swift Code :</b> {{ $invoice->supplier->code }} <br>
                        {{ $invoice->supplier->paybill ? "({$invoice->supplier->paybill})" : '' }} --}}
                <br><br>
            @endif
            <b>Terms: </b> {{ $invoice->terms ? $invoice->terms : '' }}<br>
        </td>
        {{-- <td width="5%">&nbsp;</td> --}}

        </td>
        </tr>

    </table>
</body>

</html>

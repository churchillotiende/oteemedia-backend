<html>

<head>
    <title>WITHHOLDING CERTIFICATE</title>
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
</head>

<body>
    <sethtmlpagefooter name="myfooter" value="on" />
    <table width="100%" style="font-size: 10pt;margin-top:5px;">
        <tr>
            <td style="text-align: center;" width="100%" class="headerData">
                <span style="font-size:15pt; color:#0f4d9b; text-transform:uppercase;"><b>WITHHOLDING
                        CERTIFICATE</b></span>
            </td>
        </tr>
    </table><br>
    <table width="100%" style="font-family: serif;font-size:10pt;" cellpadding="10">
        <tr>
            <td width="100%" style="border: 0.1mm solid #888888; "><span style="font-size: 7pt; color: #555555; font-family: sans;">CLIENT DETAILS:</span><br><br>
                <b>Client Name : </b>{{ $withholdingCertificate->client->name }}<br>
                <b>Client Tax Pin : </b>{{ $withholdingCertificate->client->tax_id }}<br>
                <b>Address : </b>{{ $withholdingCertificate->client->address }}<br>
                <b>Email : </b>{{ $withholdingCertificate->client->email }}<br>
                <b>Cell : </b> {{ $withholdingCertificate->client->phone_number }}<br>
        </tr>
    </table><br>
    <table width="100%" style="font-family: serif;font-size:10pt;" cellpadding="10">
        <tr>
            <td width="100%" style="border: 0.1mm solid #888888;">
                <span style="font-size: 7pt; color: #555555; font-family: sans;">REFERENCE DETAILS:</span><br><br>
                <b>Certificate No : </b> {{ $withholdingCertificate->reference_number }}<br>
                <b>Certificate Serial No : </b> {{ $withholdingCertificate->certificate_serial_no }}<br>
                <b>Certificate Date : </b>{{ $withholdingCertificate->certificate_date }}<br><br>
                <b>Certificate Type : </b>{{ $withholdingCertificate->withholding_certificate }}<br><br>

                <b>Invoice No : </b>{{ $withholdingCertificate->invoice->reference_number }}<br>
                <b>Amount: </b>{{ $withholdingCertificate->amount_withheld }}<br>
                <b>Payment Date: </b>{{ $withholdingCertificate->payment_date }}<br>
            </td>
        </tr>
    </table><br>

    @if ($withholdingCertificate->notes)
        <table width="100%" style="font-family: serif;font-size:10pt;" cellpadding="10">
            <tr>
                <td width="100%" style="border: 0.1mm solid #888888;">
                    <span style="font-size: 7pt; color: #555555; font-family: sans;">Notes:</span><br><br>
                    <b> {{ $withholdingCertificate->notes }}</b>
                </td>
            </tr>
        </table>
    @endif
</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 150px;
            height: auto;
        }

        .title {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .payslip-details {
            margin-bottom: 20px;
        }

        .payslip-details table {
            width: 100%;
            border-collapse: collapse;
        }

        .payslip-details th,
        .payslip-details td {
            padding: 8px;
            border: 1px solid #ccc;
        }

        .payslip-details th {
            background-color: #f2f2f2;
            text-align: left;
        }

        .actions {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <img src="{{ public_path($saved_print_logo) }}" alt="Logo" class="logo">
            <h2 class="title">AFRICAN BIODIVERSITY NETWORK</h2>
        </div>

        <div class="payslip-details">
            <h3>Payslip for the month of{{ $salary->month }} {{ $salary->year }} </h3>
            <table>
                <tr>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
                <tr>
                    <td>Basic Salary</td>
                    <td>{{ number_format($salary->basic_salary, 2) }}</td>
                </tr>
                @foreach ($salary->employee->fields as $field)
                    <tr>
                        @if ($field->type === 'Income')
                            <td>{{ $field->title }}</td>
                            <td>{{ number_format($field->description, 2) }}</td>
                        @endif
                    </tr>
                @endforeach
                <tr>
                    <td>Total Allowances</td>
                    <td>{{ number_format($salary->total_allowances, 2) }}</td>
                </tr>
                <tr>
                    <td>Gross Salary</td>
                    <td>{{ number_format($salary->gross_salary, 2) }}</td>
                </tr>
                @foreach ($salary->employee->fields as $field)
                    <tr>
                        @if ($field->type === 'Deductions')
                            <td>{{ $field->title }}</td>
                            <td>-{{ number_format($field->description, 2) }}</td>
                        @endif
                    </tr>
                @endforeach
                <tr>
                    <td>Deductions Before Tax</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Tax</td>
                    <td>{{ number_format($salary->tax, 2) }}</td>
                </tr>
                <tr>
                    <td>Total Deductions Before Tax</td>
                    <td>{{ number_format($salary->total_deductions_before_tax, 2) }}</td>
                </tr>
                <tr>
                    <td>Taxable Pay</td>
                    <td>{{ number_format($salary->taxable_pay, 2) }}</td>
                </tr>
                <tr>
                    <td>Less Personal Reliefs</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Tax Relief</td>
                    <td>{{ number_format($salary->tax_relief, 2) }}</td>
                </tr>
                <tr>
                    <td>P.A.Y.E</td>
                    <td>{{ number_format($salary->paye, 2) }}</td>
                </tr>
                <tr>
                    <td>Deductions After Tax</td>
                    <td>{{ number_format($salary->deductions_after_tax, 2) }}</td>
                </tr>
                <tr>
                    <td>Total Deductions After Tax</td>
                    <td>{{ number_format($salary->total_deductions_after_tax, 2) }}</td>
                </tr>
                <tr>
                    <td>Net Pay</td>
                    <td>{{ number_format($salary->net_pay, 2) }}</td>
                </tr>
            </table>
        </div>

    </div>

</body>

</html>

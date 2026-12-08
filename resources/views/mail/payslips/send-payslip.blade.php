{{-- prettier-ignore --}}
<x-mail::message>
# Payslip for {{ $payslip->employee_name }} - {{ $payslip->month }} {{ $payslip->year }}

<x-mail::table>
    | | |
    |:------------- |:-------------|
    | Employee Name | {{ $payslip->employee_name }} |
    | Basic Salary | {{ $payslip->basic_salary }} |
    | Year | {{ $payslip->year }} |
    | Month | {{ $payslip->month }} |
    | Status | {{ $payslip->status }} |
    <!-- Add more fields as needed -->
</x-mail::table>

{{-- Add more sections or tables as needed --}}
Sincerely,<br>
{{ config('app.name') }}
</x-mail::message>

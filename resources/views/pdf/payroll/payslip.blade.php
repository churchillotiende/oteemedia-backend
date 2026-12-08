<x-pdf.app title="payslip">
    <div class="flex justify-between">
        <div>
            <h3 class="text-xl font-bold">Payslip #{{ $payslip_id }}</h3>
            <h5>{{ $payroll_record_no }} - {{ $payroll_batch_name }}</h5>
        </div>
    </div>

    <table class="w-full mt-10">
        <thead class="bg-gray-200 rounded-lg text-xs">
            <tr>
                <x-pdf.data.th text="Employee" />
                <x-pdf.data.th text="National ID" />
                <x-pdf.data.th text="Employee ID" />
                <x-pdf.data.th text="Designation" />
            </tr>
        </thead>
        <tbody>
            <x-pdf.data.tr>
                <x-pdf.data.td text="{{ $employee_name }}" />
                <x-pdf.data.td text="{{ $employee_national_id }}" />
                <x-pdf.data.td text="{{ $employee_id }}" />
                <x-pdf.data.td text="{{ $employee_designation }}" />
            </x-pdf.data.tr>
        </tbody>
    </table>

    <table class="w-full mt-10">
        <thead class="bg-gray-200 rounded-lg text-xs">
            <tr>
                <x-pdf.data.th text="Payroll ID" />
                <x-pdf.data.th text="Month" />
                <x-pdf.data.th text="Year" />
                <x-pdf.data.th text="Batch Name" />
            </tr>
        </thead>
        <tbody>
            <x-pdf.data.tr>
                <x-pdf.data.td text="{{ $payroll_record_no }}" />
                <x-pdf.data.td text="{{ $month }}" />
                <x-pdf.data.td text="{{ $year }}" />
                <x-pdf.data.td text="{{ $payroll_batch_name }}" />
            </x-pdf.data.tr>
        </tbody>
    </table>

    <table class="w-full mt-10">
        <thead class="bg-gray-200 rounded-lg text-xs">
            <tr>
                <x-pdf.data.th text="NAME" />
                <x-pdf.data.th text="AMOUNT" class="text-right" />
            </tr>
        </thead>
        <tbody>
            @foreach ($payslip_details as $key => $value)
                <x-pdf.data.tr>
                    <x-pdf.data.td text="{{ $key }}" />
                    <x-pdf.data.td class="text-right" text="{{ $value }}" />
                </x-pdf.data.tr>
            @endforeach
        </tbody>
    </table>
</x-pdf.app>

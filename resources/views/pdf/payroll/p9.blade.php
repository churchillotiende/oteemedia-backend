<x-pdf.app title="p9">
    <div class="flex justify-start">
        <div>
            <h3 class="text-xl font-bold">Domestic Taxes Department</h3>
            <h5>Tax Deduction Year, {{ $year }}</h5>
        </div>
    </div>

    <div class="mt-10 grid grid-cols-2 gap-10 items-start">
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <x-pdf.data.tr>
                    <x-pdf.data.td text="Employer's Name:" />
                    <x-pdf.data.td :text="$company->name" />
                </x-pdf.data.tr>
                <x-pdf.data.tr>
                    <x-pdf.data.td text="Employee's Main Name:" />
                    <x-pdf.data.td :text="$employee->name" />
                </x-pdf.data.tr>
                <x-pdf.data.tr>
                    <x-pdf.data.td text="Employee's Other Names:" />
                    <x-pdf.data.td :text="$employee->surname" />
                </x-pdf.data.tr>
            </tbody>
        </table>

        <table>
            <thead>
                <tr>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <x-pdf.data.tr>
                    <x-pdf.data.td text="Employer's Pin:" />
                    <x-pdf.data.td :text="$company->kra_pin" />
                </x-pdf.data.tr>
                <x-pdf.data.tr>
                    <x-pdf.data.td text="Employee's Pin:" />
                    <x-pdf.data.td :text="$employee->statutory?->kra_pin ?? ''" />
                </x-pdf.data.tr>
            </tbody>
        </table>
    </div>

    <table class="w-full mt-10">
        <thead class="bg-gray-200 rounded-lg text-xs">
            <tr>
                <x-pdf.data.th text="" :border="true" />
                <x-pdf.data.th text="Basic Salary" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Benefits Non-Cash**" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Value of Quarters**" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Total Gross Pay" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th colspan="3" :border="true">
                    <x-slot:text>
                        <div class="text-right whitespace-normal">
                            <div>Defined Contribution Retirement Scheme**</div>
                            <div>E</div>
                        </div>
                    </x-slot>
                </x-pdf.data.th>
                <x-pdf.data.th text="Owner Occupied Interest**" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Retirement Contribution and Owner Occupied Interest**" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Chargable Pay" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Tax Charged" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Personal Relief" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="Insurance Relief" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="PAYE Tax (J-K)" class="text-right" :wrap="true" :border="true" />
            </tr>
            <tr>
                <x-pdf.data.th text="Month" :border="true" />
                <x-pdf.data.th text="A" class="text-right" :border="true" />
                <x-pdf.data.th text="B" class="text-right" :border="true" />
                <x-pdf.data.th text="C" class="text-right" :border="true" />
                <x-pdf.data.th text="D" class="text-right" :border="true" />
                <x-pdf.data.th text="E1(30% of A)" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="E2 Actual" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th text="E3 Fixed" class="text-right" :wrap="true" :border="true" />
                <x-pdf.data.th :border="true">
                    <x-slot:text>
                        <div class="text-right whitespace-normal">
                            <div>F</div>
                            <div>Amount of Interest</div>
                        </div>
                    </x-slot>
                </x-pdf.data.th>
                <x-pdf.data.th :border="true">
                    <x-slot:text>
                        <div class="text-right whitespace-normal">
                            <div>G</div>
                            <div>The lowest of E added to F</div>
                        </div>
                    </x-slot>
                </x-pdf.data.th>
                <x-pdf.data.th text="H" class="text-right" :border="true" />
                <x-pdf.data.th text="I" class="text-right" :border="true" />
                <x-pdf.data.th text="J" class="text-right" :border="true" />
                <x-pdf.data.th text="K" class="text-right" :border="true" />
                <x-pdf.data.th text="L" class="text-right" :border="true" />
            </tr>
        </thead>
        <tbody>
            @foreach ($payslips as $p)
                <x-pdf.data.tr>
                    <x-pdf.data.td :border="true" text="{{ $p['month'] }}" />
                    <x-pdf.data.td text="{{ $p['basic_salary'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['benefits_non_cash'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['value_of_quarters'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['total_gross_pay'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['defined_contribution_e1'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['defined_contribution_e2'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['defined_contribution_e3'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['owner_occupied_interest'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['retirement_contribution'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['chargable_pay'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['tax_charged'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['personal_relief'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['insurance_relief'] }}" class="text-right" :border="1" />
                    <x-pdf.data.td text="{{ $p['paye'] }}" class="text-right" :border="1" />
                </x-pdf.data.tr>
            @endforeach
            <x-pdf.data.tr>
                <x-pdf.data.td text="TOTALS" :border="true" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['basic_salary'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['benefits_non_cash'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['value_of_quarters'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['total_gross_pay'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['defined_contribution_e1'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['defined_contribution_e2'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['defined_contribution_e3'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['owner_occupied_interest'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['retirement_contribution'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['chargable_pay'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['tax_charged'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['personal_relief'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['insurance_relief'] }}" class="text-right" :border="1" style="font-weight: bold;" />
                <x-pdf.data.td text="{{ $sums['paye'] }}" class="text-right" :border="1" style="font-weight: bold;" />
            </x-pdf.data.tr>
        </tbody>
    </table>

    <div class="mt-10 grid grid-cols-3 gap-10 items-start">
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <x-pdf.data.tr>
                    <x-pdf.data.td text="TOTAL CHARGABLE PAY (COL,H) Kshs:" />
                    <x-pdf.data.td text="{{ $sums['chargable_pay'] }}" />
                </x-pdf.data.tr>
                <x-pdf.data.tr>
                    <x-pdf.data.td text="TOTAL TAX (COL,L) Kshs:" />
                    <x-pdf.data.td text="{{ $sums['paye'] }}" />
                </x-pdf.data.tr>
            </tbody>
        </table>
    </div>
</x-pdf.app>

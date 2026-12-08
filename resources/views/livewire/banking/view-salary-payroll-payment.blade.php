<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $salary_payroll->batch_name }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Payrolls" href="{{ route('payroll.salary-payrolls') }}" />
            <x-nav.crumbs.active title="View {{ $salary_payroll->record_no_string }}" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('payroll-payments.list') }}" />
            <x-action.button class="btn-sm" text="Make Payment" icon="fa-solid fa-dollar" data-bs-toggle="modal" data-bs-target="#paySalary" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-2">
            <div class="col-12 col-md-6">
                <x-form.input label="Month" placeholder="Month" wire:model="month" name="month" readonly />
            </div>
            <div class="col-12 col-md-6">
                <x-form.input label="Year" placeholder="Year" wire:model="year" name="year" readonly />
            </div>
        </div>
    </x-card.base>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>
                    <input type="checkbox" wire:model="selectAll" wire:click="toggleSelectAll" />
                </th>
                <th>ID </th>
                <th>Employee Name</th>
                <th scope="col" class="text-end">Gross Pay</th>
                <th scope="col" class="text-end">Taxable Pay</th>
                <th scope="col" class="text-end">NSSF</th>
                <th scope="col" class="text-end">Gross Income Tax</th>
                <th scope="col" class="text-end">Insurance Relief</th>
                <th scope="col" class="text-end">Personal Relief</th>
                <th scope="col" class="text-end">PAYE</th>
                <th scope="col" class="text-end">NHIF</th>
                <th scope="col" class="text-end">Net Pay</th>
                <th>Actions</th>
            </x-slot>

            <x-slot:tbody>
                @foreach ($this->salary_payroll->payslips as $payslip)
                    <tr>
                        <td>
                            <input type="checkbox" wire:model="selectedPayslips.{{ $payslip->id }}" value="{{ $payslip->id }}" wire:click="toggleSelectedPayslips"
                                id="payslip-{{ $payslip->id }}" />
                            <label for="payslip-{{ $payslip->id }}" class="custom_check"></label>
                        </td>
                        <td>{{ $payslip->id }}</td>
                        <td>{{ $payslip->employee->name }}</td>
                        <td class="text-end">{{ number_format($payslip->gross_salary, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->taxable_salary, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->nssf, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->gross_income_tax, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->insurance_relief, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->personal_relief, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->net_income_tax, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->nhif, 2) }}</td>
                        <td class="text-end">{{ number_format($payslip->net_salary, 2) }}</td>
                        <x-data.td-action-dropdown>
                            <x-data.td-action-download-link href="{{ route('payroll.salary-payrolls.payslips.pdf', $payslip->id) }}" />
                        </x-data.td-action-dropdown>
                    </tr>
                @endforeach

                <tr>
                    <td colspan="4" class="text-lg font-weight-bold">Grand Total</td>
                    <td>{{ numberFormat($payslip->totalNssf()) }}</td>
                    <td>{{ numberFormat($payslip->totalGrossIncomeTax()) }}</td>
                    <td>{{ numberFormat($payslip->totalInsuranceRelief()) }}</td>
                    <td>{{ numberFormat($payslip->totalPersonalRelief()) }}</td>
                    <td>{{ numberFormat($payslip->totalNetIncomeTax()) }}</td>
                    <td>{{ numberFormat($payslip->totalNhif()) }}</td>
                    <td>{{ numberFormat($payslip->totalNetSalary()) }}</td>
                    <td colspan="4"></td>
                </tr>

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-layouts.modal id="paySalary" title="Add Payment for Salary" size="lg">
        <form class="" wire:submit.prevent="paySalary">
            <div class="row hidden">
                <div class="col-md-12">
                    <x-form.input label="Salary Payroll Id" wire:model="record_no" disabled />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.select id="columnName" label="Payment for" name="columnName" wire:model.live="columnName">
                        <option value="" disabled>--Payment for--</option>
                        @foreach ($payslipColumns as $column)
                            <option value="{{ $column }}">{{ $column }}</option>
                        @endforeach
                    </x-form.select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.input type="number" label="Amount" wire:model.live="amount" step="0.01" name="amount" />

                </div>
                <div class="col-md-6">
                    <x-form.input type="date" label="Payment date" wire:model="payment_date" name="payment_date" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.select label="Recognise On" name="debitaccountId" wire:model="debitaccountId">
                        <option value="-1" disabled>--Debit Account--</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-md-6">
                    <x-form.select label="Payment Account" name="accountId" wire:model="accountId">
                        <option value="-1" disabled>--Payment Account--</option>
                        @foreach ($bankAccounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.select label="Donor Account" wire:model.live.debounce.750ms="donor_id" name="donor_id">
                        <option value="">Select Donor Account</option>
                        @foreach ($donors as $donor)
                            <option value="{{ $donor->id }}">{{ $donor->name }}
                            </option>
                        @endforeach
                    </x-form.select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.select label="Project" wire:model.live.debounce.750ms="project_id" name="project_id">
                        <option value="">Select Project</option>
                        @if (!empty($projects))
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}
                                </option>
                            @endforeach
                        @endif
                    </x-form.select>
                </div>
                <div class="col-md-6">
                    <x-form.select label="Sub Project" wire:model.live.debounce.750ms="sub_project_id" name="sub_project_id">
                        <option value="">Select Sub Project</option>
                        @if (!empty($subProjects))
                            @foreach ($subProjects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}
                                </option>
                            @endforeach
                        @endif
                    </x-form.select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.select label="Type" wire:model="type" name="type">
                        <option value="" disabled>--Select type--</option>
                        @foreach ($types as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </x-form.select>
                </div>

                <div class="col-md-6">
                    <x-form.select label="System Code" wire:model="system_code_id" name="system_code_id" type="number">
                        <option value="-1">--Select Budget Code--</option>
                        @foreach ($codes as $code)
                            <option value="{{ $code->id }}">{{ $code->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <x-form.input label="Class" wire:model="class" name="class" />
                </div>
                <div class="col-md-6">
                    <x-form.select label="Conversion rate" wire:model="currency_conversion_rate_id" name="currency_conversion_rate_id" type="number" step="0.001">
                        <option value="-1">--Select Currency Conversion Rate--</option>
                        @foreach ($conversionRates as $rate)
                            <option value="{{ $rate->id }}">{{ $rate->conversion_rate }}</option>
                        @endforeach
                    </x-form.select>
                </div>

            </div>
            <br>

            <br>

            <div hidden class="col-12 col-md-6 pt-2">
                <div class="col-12 col-md-4 col-lg-3 d-flex">
                    <label class="custom_check">
                        <input type="checkbox" wire:model="checkbox" wire:click="toggleCheckbox" />
                        <span class="checkmark"></span>
                    </label>
                    <div class="px-4 pt-1 text-nowrap d-flex flex-column">
                        <span>Deduct Withholding Tax</span>
                    </div>
                </div>
            </div>

            <br>
            @if ($checkbox)
                <div class="row">
                    <div class="col-md-6">
                        <x-form.input type="number" label="Withholding %" name="withholdingPercent" wire:model="withholdingPercent" /> <!-- Bind to a property -->
                    </div>
                </div>
            @endif

            <div class="row">
                <x-form.select label="Payment Method" wire:model="payment_method" name="payment_method">

                    <option value="">Select payment method</option>
                    <option value="cheque">CHEQUE</option>
                    <option value="bank-transfer">BANK TRANSFER</option>
                    <option value="other">OTHER</option>
                </x-form.select>
            </div>
            <br />
            <br />
            <div class="row">
                <x-form.select label="Approved By" wire:model="approved_by" name="approved_by">

                    <option value="">Select Approver</option>
                    @foreach ($approvers as $approver)
                        <option value="{{ $approver->id }}">{{ $approver->name }}{{ $approver->surname }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <br>
            <br>
            <div class="row">
                <div class="col-md-12">
                    <x-form.textarea label="Notes" placeholder="notes" wire:model="notes" name="notes" />
                </div>
            </div>

            <br>

            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Pay" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>

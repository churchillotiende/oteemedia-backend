<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>
    {{-- 9638524 --}}
    <x-layouts.page-header title="Employees">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Add Employee" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('employees.view-employees') }}" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <form action="{{ route('all/employee/store') }}">
            <div class="row" x-data="{ tab: 0 }">
                <div class="col-md-3">
                    <section style="cursor:pointer;" :class="{ 'active-tab': tab === 0 }" class="section-link pb-2 mt-2" x-on:click.prevent="tab = 0">Bio Data</section>
                    <section style="cursor:pointer;" :class="{ 'active-tab': tab === 1 }" class="section-link pb-2 mt-2" x-on:click.prevent="tab = 1">Salary</section>
                    <section style="cursor:pointer;" :class="{ 'active-tab': tab === 2 }" class="section-link pb-2 mt-2" x-on:click.prevent="tab = 2">Job Details</section>
                    <section style="cursor:pointer;" :class="{ 'active-tab': tab === 3 }" class="section-link pb-2 mt-2" x-on:click.prevent="tab = 3">Bank Details</section>
                    <section style="cursor:pointer;" :class="{ 'active-tab': tab === 4 }" class="section-link pb-2 mt-2" x-on:click.prevent="tab = 4">Next of Kin</section>
                    <section style="cursor:pointer;" :class="{ 'active-tab': tab === 5 }" class="section-link pb-2 mt-2" x-on:click.prevent="tab = 5">Statutory</section>
                    <section style="cursor:pointer;" :class="{ 'active-tab': tab === 6 }" class="section-link pb-2 mt-2" x-on:click.prevent="tab = 6">Documents</section>

                </div>
                <div class="col-md-9 form-section pb-2" x-show="tab ==0">
                    <div class="row  pb-3">
                        <div class="col-md-6 col-sm-6">
                            <x-form.input label="Employee ID*" placeholder="Employee ID" wire:model.live="emp_id" name="emp_id" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="First Name*" placeholder="First Name" wire:model="name" name="name" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Last Name" wire:model="surname" />
                        </div>

                        <div class="col-md-6">
                            <x-form.input label="Email Address*" type="email" placeholder="Email Address" wire:model="email" name="email" />
                        </div>
                        <div class="col-sm-6">
                            <x-form.input label="Phone Number*" placeholder="Phone Number" wire:model="phone" name="phone" />
                        </div>
                        <div class="col-sm-6">
                            <x-form.select label="Gender" wire:model="gender">
                                <option value="-1" selected disabled>--Select Gender--</option>
                                @foreach ($genders as $key => $data)
                                    <option value="{{ $data->name }}" class="text-capitalize">
                                        {{ $data->name }}
                                    </option>
                                @endforeach

                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.select label="Marital Status" wire:model="marital_status">
                                <option value="-1" selected disabled>Select Marital Status</option>
                                @foreach ($maritalStatuses as $key => $data)
                                    <option value="{{ $data->name }}}" class="text-capitalize">
                                        {{ $data->name }}
                                    </option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" wire:model="birthDate" label="Birth Date" />
                        </div>
                    </div>
                    <div class="row pb-3">
                        <div class="col-md-12 col-sm-12">
                            <x-form.input label="National ID/Passport No*" placeholder="National ID/Passport No" wire:model="national_id" name="national_id" />
                        </div>
                    </div>
                </div>

                {{-- Start of Bank Details --}}
                <div class="col-md-9 form-section pb-2" x-show="tab ==3">
                    <div>
                        <div class="row  pb-3">
                            <div class="col-md-6 col-sm-6">
                                <x-form.select label="Bank" wire:model.live="bank_name" name="bank_name">
                                    <option value="-1" disabled>Select Bank</option>
                                    @foreach ($banks as $data)
                                        <option value="{{ $data->name }}">{{ $data->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-sm-6">
                                <x-form.select label="Branch" wire:model="bank_branch">
                                    <option value="-1" disabled>--Select Branch--</option>
                                    @if ($bank_branches)
                                        @foreach ($bank_branches as $branch)
                                            <option value="{{ $branch->branch_name }}">{{ $branch->branch_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </x-form.select>
                            </div>

                        </div>
                        <div class="row pb-3">
                            <div class="col-sm-6">
                                <x-form.input label="Account Name" placeholder="Account Name" wire:model="account_name" name="account_name" />
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <x-form.input label="Account Number" placeholder="Account Number" wire:model="account_number" name="account_number" />
                            </div>

                        </div>
                    </div>
                </div>
                {{-- End of Bank Details --}}

                {{-- Start of Statutory Details --}}
                <div class="col-md-9 form-section pb-2" x-show="tab == 5">
                    <div class="row  pb-3">
                        <div class="col-md-6 col-sm-6">
                            <x-form.input label="KRA Pin" placeholder="KRA Pin" wire:model="kra_pin" name="kra_pin" />
                        </div>
                        <div class="col-sm-6">
                            <x-form.input label="NSSF Number" placeholder="NSSF Number" wire:model="nssf_number" name="nssf_number" />
                        </div>
                    </div>
                    <div class="row pb-3">
                        <div class="col-md-12 col-sm-6">
                            <x-form.input label="NHIF Number" placeholder="NHIF Number" wire:model="nhif_number" name="nhif_number" />
                        </div>
                    </div>
                </div>
                {{-- End of Statutory Details --}}

                {{-- Start of Next of Kin Details Details --}}
                <div class="col-md-9 form-section pb-2" x-show="tab == 4">
                    <div class="row  pb-3">
                        <div class="col-md-6 col-sm-6">
                            <x-form.input label="Full Name" placeholder="Full Name" wire:model="next_of_kin_name" name="next_of_kin_name" />
                        </div>
                        <div class="col-sm-6">
                            <x-form.input label="Phone Number" placeholder="Phone Number" wire:model="next_of_kin_contact" name="next_of_kin_contact" />
                        </div>
                    </div>
                    <div class="row pb-3">
                        <div class="col-md-6 col-sm-6">
                            <x-form.input type="file" wire:model="file_name" />
                        </div>
                        <div class="col-md-6 col-md-6">
                            <x-form.input label="Enter the Document Number" wire:model="file_number" />
                        </div>
                    </div>
                </div>
                {{-- End of Next of Kin Details Details --}}

                {{-- Start of Employee Document --}}
                <div class="col-md-9 form-section" x-show="tab == 6">
                    <div class="row">
                        <div class="col-sm-6">
                            <x-form.input type="file" label="Front ID" wire:model="front_id" />
                            <x-form.input type="file" label="Back of ID" wire:model="back_of_id" />
                            <x-form.input type="file" label="Curriculum Vitae" wire:model="cv" />
                            <x-form.input type="file" label="KCPE Certificate" wire:model="kcpe_certificate" />
                            <x-form.input type="file" label="KCSE Certificate" wire:model="kcse_certificate" />
                            <x-form.input type="file" label="Other" wire:model="other" />
                        </div>
                    </div>
                </div>
                {{-- End of Employee Document --}}

                {{-- Start of Job Details Form --}}

                <div class="col-md-9 form-section" x-show="tab == 2">
                    <div class="row pb-2">

                        <div class="row pb-3">
                            <div class="col-sm-6">
                                <x-form.select label="Department *" wire:model="department" name="department">
                                    <option value="-1" disabled>Select Department</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->name }}"> {{ $dept->name }} </option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-sm-6">
                                <x-form.select label="Designation *" wire:model="designation">
                                    <option value="-1" disabled>--Select Designation--</option>
                                    @foreach ($designations as $key => $designation)
                                        <option value="{{ $designation->name }}" class="text-capitalize">
                                            {{ $designation->name }}
                                        </option>
                                    @endforeach
                                </x-form.select>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <x-form.select label="Employement Type" wire:model.live="type_of_employeement">
                                <option value="-1" selected disabled>Type of Employment</option>
                                @foreach ($typeOfEmployments as $key => $data)
                                    <option value="{{ $data->name }}" class="text-capitalize">
                                        {{ $data->name }}
                                    </option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-6">
                            <x-form.input label="Start Date" type="date" wire:model="start_date" name="start_date" />
                        </div>
                        <div class="col-sm-6">
                            <x-form.select label="Position Level" wire:model="position_level">
                                <option value="-1" selected disabled>Position Level</option>
                                @foreach ($positionLevels as $key => $data)
                                    <option value="{{ $data->name }}}" class="text-capitalize">
                                        {{ $data->name }}
                                    </option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>
                    @if ($type_of_employeement === 'Contract')
                        <div class="row">
                            <div class="col-md-12">
                                <x-form.input label="End Date" type="date" wire:model="end_date" name="end_date" />
                            </div>
                        </div>
                    @endif
                    <div class="row pb-3">
                        <div class="col-sm-12">
                            <x-form.select label="Company Branch" wire:model="company_branch">
                                {{-- @foreach ($designations as $key => $designation) --}}
                                <option value="-1" selected disabled>Select Company Branch</option>
                                <option value="OteeLabs Thika" class="text-capitalize">
                                    OteeLabs Thika
                                </option>
                                <option value="OteeLabs Arusha" class="text-capitalize">
                                    OteeLabs Arusha
                                </option>
                                {{-- @endforeach --}}
                            </x-form.select>
                        </div>
                    </div>

                    <div class="row pb-3">
                        <div class="col-md-12">
                            <x-form.textarea label="Contract Details" placeholder="Contract Details" wire:model="contract_details" />
                        </div>
                    </div>
                </div>

                {{-- End of Job Details Form --}}

                {{-- Start of Salary Details --}}
                <div class="col-md-9 form-section" x-show="tab ==1">

                    <div class="row around 10">
                        <div class="col-md-12">
                            <div class="form-group">
                                <x-form.input label="Basic Salary*" placeholder="Basic Salary" type="number" wire:model="basic_salary" name="basic_salary" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.defer="deduct_nhif">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Deduct NHIF
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.defer="deduct_nssf">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Deduct NSSF
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.defer="deduct_payee">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Deduct PAYE
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model="allow_personal_relief">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Allow Personal Relief
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div hidden class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Allow Employer Pension
                                </label>
                            </div>
                        </div>
                        <div hidden class="col-md-6 mt-3">
                            <div class="form-group">
                                <label>Account Name</label>
                                <input type="text" class="form-control" id="salaryField2" name="salaryField2" wire:model.defer="account_name">
                            </div>
                        </div>
                    </div>

                    <div hidden class="row">
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox">
                                <label class="form-check-label" for="exampleCheckbox" wire:model.defer="deduct_withholding">
                                    Deduct Withholding
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.defer="allow_overtime">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Allow Overtime
                                </label>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div>
                            {{-- Loop through the cards --}}
                            @foreach ($cards as $cardIndex => $card)
                                <x-card.base>
                                    <div class="row g-2 pb-2">
                                        <div class="d-flex g-1 align-items-end pb-2">
                                            <h5 class="px-2">{{ $card['title'] }}</h5>
                                        </div>
                                        {{-- Add any validation errors here --}}
                                    </div>

                                    <div class="row g-1">
                                        {{-- Loop through the fields of the card --}}
                                        @foreach ($card['fields'] as $fieldIndex => $field)
                                            <div class="d-flex col-12 p-2 align-items-end border shadow-sm rounded" wire:key="{{ $fieldIndex }}">
                                                <div class="px-2">
                                                    <x-action.button outline="1"
                                                        wire:click="{{ $card['title'] == 'Income' ? 'removeIncomeField' : 'removeDeductionsField' }}({{ $cardIndex }}, {{ $fieldIndex }})"
                                                        icon="fa-solid fa-xmark" color="danger" size="sm" />
                                                </div>
                                                <div class="row g-2 flex-grow-1">
                                                    @if ($field['title'])
                                                        {{-- Display select dropdown for existing field titles --}}
                                                        <div class="col-12 col-md-6">
                                                            <x-form.select label="{{ $card['title'] == 'Income' ? 'Income Head' : 'Deduction Head' }}"
                                                                wire:model="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.title">
                                                                <option value="">Select a Title</option>
                                                                @foreach ($card['existingFieldTitles'] as $existingFieldTitle)
                                                                    <option value="{{ $existingFieldTitle }}">
                                                                        {{ $existingFieldTitle }}</option>
                                                                @endforeach
                                                            </x-form.select>
                                                        </div>
                                                    @else
                                                        {{-- Display input field for new title --}}
                                                        <div class="col-12 col-md-6">
                                                            <x-form.input label="{{ $card['title'] == 'Income' ? 'Income Head*' : 'Deduction Head*' }}"
                                                                placeholder="{{ $card['title'] == 'Income' ? 'Income Head' : 'Deduction Head' }}"
                                                                wire:model="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.title" />
                                                        </div>
                                                    @endif
                                                    <div class="col-12 col-md-6">
                                                        {{-- Input field for amount --}}
                                                        <x-form.input label="Amount*" placeholder="Amount" type="number"
                                                            wire:model="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.value"
                                                            name="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.value" />
                                                    </div>
                                                    <x-form.input hidden wire:model="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.type" />
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="d-flex justify-content-center mt-2 pr-2">
                                        <x-action.button text="Add New Field" outline="1" wire:click="addNewField({{ $cardIndex }})" icon="fa-solid fa-plus"
                                            size="sm" />
                                        {{-- Determine the type of the card and pass it to the addField method --}}
                                        @if ($card['title'] == 'Income')
                                            <x-action.button text="Add Income Select Field" outline="1" wire:click="addField({{ $cardIndex }}, 'Income')"
                                                icon="fa-solid fa-plus" size="sm" />
                                        @else
                                            <x-action.button text="Add Deduction Select Field" outline="1" wire:click="addField({{ $cardIndex }}, 'Deductions')"
                                                icon="fa-solid fa-plus" size="sm" />
                                        @endif
                                    </div>
                                </x-card.base>
                            @endforeach
                        </div>

                    </div>
                </div>
                {{-- End of Salary Details --}}
            </div>
            </div>
            </div>
            {{-- @endforeach --}}

            <div class="row">
                <div style="padding-top: 10px;">
                    <x-action.button text="Submit" type="submit" wire:click.prevent="submit" />
                </div>
            </div>

        </form>
    </x-card.base>

</x-layouts.page>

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
            {{-- Display validation errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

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
                        <div class="col-md-12">
                            <x-form.input label="First Name*" placeholder="First Name" wire:model="name" name="name" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Last Name" wire:model="surname" name="surname" />
                        </div>

                        <div class="col-md-6">
                            <x-form.input label="Email Address*" type="email" placeholder="Email Address" wire:model="email" name="email" />
                        </div>
                        <div class="col-sm-6">
                            <x-form.input label="Phone Number*" placeholder="Phone Number" wire:model="phone" name="phone" type="number" />
                        </div>
                        <div class="col-sm-6">
                            <x-form.select label="Gender*" wire:model="gender_id" name="gender_id">
                                <option value="-1" disabled>--Select Gender--</option>
                                @foreach ($genders as $key => $data)
                                    <option value="{{ $data->id }}" class="text-capitalize">
                                        {{ $data->name }}
                                    </option>
                                @endforeach

                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.select label="Marital Status" wire:model="marital_status_id" name="marital_status_id">
                                <option value="-1" disabled>Select Marital Status</option>
                                @foreach ($maritalStatuses as $key => $data)
                                    <option value="{{ $key }}" class="text-capitalize">
                                        {{ $data->name }}
                                    </option>
                                @endforeach
                            </x-form.select>
                        </div>
                        <div class="col-md-6">
                            <x-form.input type="date" wire:model="birthDate" label="Birth Date" name="birthDate" />
                        </div>
                    </div>
                    <div class="row pb-3">
                        <div class="col-md-12 col-sm-12">
                            <x-form.input label="National ID/Passport No*" placeholder="National ID/Passport No" wire:model="national_id" name="national_id" type="text" />
                        </div>
                    </div>
                    <div class="row pb-3">
                        <div class="">
                            @if ($avatar)
                                <img class="inline-block" src="{{ $avatar->temporaryUrl() }}" alt="User Image" width="100px" height="100px">
                            @else
                                <img class="inline-block" src="{{ $photo }}" alt="User Image" width="100px" height="100px">
                            @endif
                            <div class="fileupload btn">
                                <span class="btn-text"></span>
                                <input class="upload" type="file" wire:model="avatar">
                            </div>
                        </div>
                        {{-- <div class="">
                            @if ($tempAvatarUrl)
                                <img class="inline-block" src="{{ $tempAvatarUrl }}" alt="User Image">
                            @else
                                <img class="inline-block" src="{{ asset('assets/img/profiles/avatar-02.jpg') }}"
                                    alt="User Image">
                            @endif
                            <div class="fileupload btn">
                                <span class="btn-text">edit</span>
                                <input class="upload" type="file" wire:model="avatar">
                            </div>
                        </div> --}}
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
                                <x-form.select label="Branch" wire:model="bank_branch" name="bank_branch">
                                    <option value="-1" disabled>--Select Branch--</option>
                                    @if (!empty($bank_branches))
                                        @foreach ($bank_branches as $branch)
                                            <option value="{{ $branch->branch_name }}" @if ($branch->branch_name == $bank_branch) selected @endif>
                                                {{ $branch->branch_name }}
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
                            <x-form.input label="Phone Number" placeholder="Phone Number" wire:model="next_of_kin_contact" name="next_of_kin_contact" type="number" />
                        </div>
                    </div>
                    <div class="row pb-3">
                        <div class="col-12">
                            <x-form.input type="file" wire:model="media_path" name="media_path" accept="application/pdf">
                                <x-slot:label>
                                    <span class="d-flex justify-content-between w-100">
                                        <span>Identification Document</span>
                                        @if ($current_path)
                                            <a href="{{ \Storage::url($current_path) }}" target="_blank" rel="noopener noreferrer">
                                                Download Current
                                            </a>
                                        @endif
                                    </span>
                                </x-slot:label>
                            </x-form.input>
                        </div>
                        <div class="col-12 col-md-12 g-2">
                            <x-form.input label="Enter the Document Number" wire:model="file_number" />
                        </div>
                    </div>
                </div>
                {{-- End of Next of Kin Details Details --}}

                {{-- Start of Employee Document --}}
                <div class="col-md-9 form-section" x-show="tab == 6">

                    <x-form.input type="file" wire:model="front_id" name="front_id" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>Front ID Document</span>
                                @if ($frontIdPath)
                                    <a href="{{ \Storage::url($frontIdPath) }}" target="_blank" rel="noopener noreferrer">
                                        Download Current
                                    </a>
                                @endif
                            </span>
                        </x-slot:label>
                    </x-form.input>
                    <x-form.input type="file" wire:model="back_of_id" name="back_of_id" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>Back ID Document</span>
                                @if ($backOfIdPath)
                                    <a href="{{ \Storage::url($backOfIdPath) }}" target="_blank" rel="noopener noreferrer">
                                        Download Current
                                    </a>
                                @endif
                            </span>
                        </x-slot:label>
                    </x-form.input>
                    <x-form.input type="file" wire:model="cv" name="cv" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>CV Document</span>
                                @if ($cvPath)
                                    <a href="{{ \Storage::url($cvPath) }}" target="_blank" rel="noopener noreferrer">
                                        Download Current
                                    </a>
                                @endif
                            </span>
                        </x-slot:label>
                    </x-form.input>

                    <x-form.input type="file" wire:model="kcpe_certificate" name="kcpe_certificate" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>KCPE Cerficate Document</span>
                                @if ($kcpeCertificatePath)
                                    <a href="{{ \Storage::url($kcpeCertificatePath) }}" target="_blank" rel="noopener noreferrer">
                                        Download Current
                                    </a>
                                @endif
                            </span>
                        </x-slot:label>
                    </x-form.input>
                    <x-form.input type="file" wire:model="kcse_certificate" name="kcse_certificate" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>KCSE Cerficate Document</span>
                                @if ($kcseCertificatePath)
                                    <a href="{{ \Storage::url($kcseCertificatePath) }}" target="_blank" rel="noopener noreferrer">
                                        Download Current
                                    </a>
                                @endif
                            </span>
                        </x-slot:label>
                    </x-form.input>

                    <x-form.input type="file" wire:model="other" name="other" accept="application/pdf">
                        <x-slot:label>
                            <span class="d-flex justify-content-between w-100">
                                <span>Other Document</span>
                                @if ($otherPath)
                                    <a href="{{ \Storage::url($otherPath) }}" target="_blank" rel="noopener noreferrer">
                                        Download Current
                                    </a>
                                @endif
                            </span>
                        </x-slot:label>
                    </x-form.input>
                </div>
                {{-- </div>
                </div> --}}
                {{-- End of Employee Document --}}

                {{-- Start of Job Details Form --}}

                <div class="col-md-9 form-section" x-show="tab == 2">
                    <div class="row pb-2">

                        <div class="row pb-3">
                            <div class="col-sm-6">
                                <x-form.select label="Department *" wire:model.live="department_id" name="department_id">
                                    <option value="-1" disabled>Select Department</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}"> {{ $dept->name }} </option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-sm-6">
                                <x-form.select label="Designation *" wire:model.live="designation_id" name="designation_id">
                                    <option value="-1" disabled>--Select Designation--</option>
                                    @foreach ($designations as $key => $designation)
                                        <option value="{{ $key }}" class="text-capitalize">
                                            {{ $designation->name }}
                                        </option>
                                    @endforeach
                                </x-form.select>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <x-form.select label="Employement Type" wire:model.live="type_of_employment_id" name="type_of_employment_id">
                                <option value="-1" selected disabled>Employment Type</option>
                                @foreach ($typeOfEmployments as $key => $data)
                                    <option value="{{ $data->id }}" class="text-capitalize">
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
                            <x-form.select label="Job Entry Level" wire:model="position_level_id" name="position_level_id">
                                <option value="-1" selected disabled>Job Entry Level</option>
                                @foreach ($positionLevels as $key => $data)
                                    <option value="{{ $data->id }}" class="text-capitalize">
                                        {{ $data->name }}
                                    </option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>
                    @if ($type_of_employment_id === '2')
                        <div class="row">
                            <div class="col-md-12">
                                <x-form.input label="End Date" type="date" wire:model="end_date" name="end_date" />
                            </div>
                        </div>
                    @endif
                    <div class="row pb-3">
                        <div class="col-sm-6">
                            <x-form.select label="Company Branch" wire:model="company_branch" name="company_branch">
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
                        <div class="col-sm-6">
                            <x-form.select label="Supervisor" wire:model="supervisor_id" name="supervisor_id">
                                <option value="-1" selected disabled>--Select Supervisor--</option>
                                @foreach ($supervisors as $key => $data)
                                    <option value="{{ $data?->id }}" class="text-capitalize">
                                        {{ $data?->name }}
                                    </option>
                                @endforeach
                            </x-form.select>
                        </div>
                    </div>

                    <div class="row pb-3">
                        <div class="col-md-12">
                            <x-form.textarea label="Contract Details" placeholder="Contract Details" wire:model="contract_details" name="contract_details" />
                        </div>
                    </div>
                </div>

                {{-- End of Job Details Form --}}

                {{-- Start of Salary Details --}}
                <div class="col-md-9 form-section" x-show="tab ==1">

                    <div class="row around 10">
                        <div class="col-md-12">
                            <div class="form-group">
                                <x-form.input label="Basic Salary*" placeholder="Basic Salary" type="number" step="0.01" wire:model="basic_salary" name="basic_salary" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.defer="deduct_nhif" name="deduct_nhif">
                                <label class="form-check-label" for="exampleCheckbox">
                                    Deduct NHIF
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3">
                            <div class="form-group">
                                <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.defer="deduct_nssf" name="deduct_nhif">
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
                        <x-card.base>
                            <div hidden class="row">
                                <div class="col-md-6 mt-3">
                                    <x-form.input label="Voluntary NSSF" name="voluntary_nsff" wire:model="voluntary_nssf" type="number" step="0.01" />
                                    <x-form.input label="Pension" name="pension" wire:model="pension" type="number" step="0.01" />
                                </div>
                                <div class="col-md-6 mt-3">
                                    <x-form.input label="Housing Levy" name="housing_levy" wire:model="housing_levy" type="number" step="0.01" />
                                </div>
                            </div>
                        </x-card.base>
                        <div hidden>

                            @foreach ($cards as $cardIndex => $card)
                                <x-card.base>
                                    <div class="row g-2 pb-2">
                                        <div class="d-flex g-1 align-items-end pb-2">
                                            <h5 class="px-2">{{ $card['title'] }}</h5>
                                        </div>

                                    </div>

                                    <div class="row g-1">
                                        @if (isset($card['fields']) && !empty($card['fields']))
                                            @foreach ($card['fields'] as $fieldIndex => $field)
                                                <div class="d-flex col-12 p-2 align-items-end border shadow-sm rounded" wire:key="{{ $fieldIndex }}">
                                                    <div class="px-2">
                                                        <x-action.button outline="1"
                                                            wire:click="{{ $card['title'] == 'Income' ? 'removeIncomeField' : 'removeDeductionsField' }}({{ $cardIndex }}, {{ $fieldIndex }})"
                                                            icon="fa-solid fa-xmark" color="danger" size="sm" />
                                                    </div>
                                                    <div class="row g-2 flex-grow-1">
                                                        @if (!empty($field['title']))
                                                            <div class="col-12 col-md-6">
                                                                <x-form.select label="{{ $card['title'] == 'Income' ? 'Income Head' : 'Deduction Head' }}"
                                                                    wire:model="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.title">
                                                                    <option value="">Select a Title</option>
                                                                    @if (!empty($card['existingFieldTitles']))
                                                                        @foreach ($card['existingFieldTitles'] as $existingFieldTitle)
                                                                            <option value="{{ $existingFieldTitle }}">
                                                                                {{ $existingFieldTitle }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </x-form.select>
                                                            </div>
                                                        @else
                                                            <div class="col-12 col-md-6">
                                                                <x-form.input label="{{ $card['title'] == 'Income' ? 'Income Head*' : 'Deduction Head*' }}"
                                                                    placeholder="{{ $card['title'] == 'Income' ? 'Income Head' : 'Deduction Head' }}"
                                                                    wire:model="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.title" />
                                                            </div>
                                                        @endif
                                                        <div class="col-12 col-md-6">

                                                            <x-form.input label="Amount*" placeholder="Amount" type="number" step="0.01"
                                                                wire:model="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.value"
                                                                name="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.value" />
                                                        </div>
                                                        <x-form.input hidden wire:model="cards.{{ $cardIndex }}.fields.{{ $fieldIndex }}.type" />
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>

                                    <div class="d-flex justify-content-center mt-2 pr-2">
                                        <x-action.button text="Add New Field" outline="1" wire:click="addNewField({{ $cardIndex }})" icon="fa-solid fa-plus"
                                            size="sm" />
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
                        <x-card.base>
                            @foreach ($fields as $k => $field)
                                <div class="d-flex col-12 align-items-end" wire:key="{{ $k }}">
                                    <div class="px-2">
                                        <x-action.rm wire:click="removeField({{ $loop->index }})" icon="fa-solid fa-trash" color="danger" size="sm" />
                                    </div>
                                    <div class="row g-2 flex-grow-1">
                                        <div class="col-md-3 g-2">
                                            <x-form.input name="fields.{{ $loop->index }}.name" wire:model="fields.{{ $loop->index }}.name" label="Name" />

                                        </div>
                                        <div class="col-md-3 g-2">
                                            <x-form.select name="fields.{{ $loop->index }}.type" wire:model="fields.{{ $loop->index }}.type" label="Type">
                                                <option disabled value="">--Select Type--</option>
                                                <option>Earning</option>
                                                <option>Deduction</option>

                                            </x-form.select>

                                        </div>

                                        <div class="col-md-3 g-2">
                                            <x-form.input label="Amount" name="fields.{{ $loop->index }}.amount" wire:model="fields.{{ $loop->index }}.amount" />
                                        </div>

                                        <div class="col-md-3 col-lg-3 d-flex">
                                            <label class="custom_check">
                                                <input type="checkbox" wire:model="fields.{{ $loop->index }}.is_taxable" />
                                                <span class="checkmark"></span>
                                            </label>
                                            <div class="px-3 pt-1 text-nowrap d-flex flex-column">
                                                <span>Is Taxable</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <br>
                            @endforeach
                            <div class="d-flex justify-content-center mt-2">
                                <x-action.button text="Add Field" outline="1" wire:click="addField" icon="fa-solid fa-plus" />
                            </div>

                            <x-card.base>
                                @foreach ($field_ids as $index => $field_id)
                                    <div>
                                        <div class="row g-1 d-flex align-items-end">
                                            <div class="pb-4 col-md-1 col-xl-1">
                                                <x-action.rm outline="1" wire:click="remove_select_field({{ $index }})" icon="fa-solid fa-trash" color="danger"
                                                    size="sm" />
                                            </div>
                                            <div class="pb-2 col-md-6 col-xl-6">
                                                <x-form.select label="Select Name" wire:model.debounce.750ms="field_ids.{{ $index }}" placeholder="Type to search"
                                                    name="field_id">
                                                    <option value="" selected>-- Select Name --</option>
                                                    @foreach ($fieldsData as $data)
                                                        <option value="{{ $data->id }}">{{ $data->name }}
                                                        </option>
                                                    @endforeach
                                                </x-form.select>

                                            </div>
                                        </div>

                                        @if (!empty($field_id))
                                            <x-data.table>
                                                <x-slot name="thead">
                                                    <th>Name</th>
                                                    <th>Type</th>
                                                    <th>Amount Type</th>
                                                    <th>Amount</th>
                                                </x-slot>
                                                <x-slot name="tbody">
                                                    @foreach ($fieldsData as $field)
                                                        @if ($field->id == $field_id)
                                                            <tr>
                                                                <td>{{ $field->name }}</td>
                                                                <td>{{ $field->type }}</td>
                                                                <td>{{ $field->amount_type }}</td>
                                                                <td>{{ $field->amount }}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </x-slot>
                                            </x-data.table>
                                        @endif
                                    </div>
                                @endforeach

                                {{-- <div class="d-flex justify-content-center mt-2">
                                        <x-action.button text="Add Select Field" outline="1" wire:click="add_select_field" icon="fa-solid fa-plus" />
                                    </div> --}}
                            </x-card.base>

                            <div class="d-flex justify-content-center mt-2">
                                <x-action.button text="Add Select Field" outline="1" wire:click="add_select_field" icon="fa-solid fa-plus" />
                            </div>

                        </x-card.base>
                    </div>
                </div>
            </div>
            <x-card.base>

                <x-action.button text="Submit" type="submit" wire:click.prevent="store({{ $cardIndex }})" />

            </x-card.base>

            </div>
            </div>
            </div>

        </form>
    </x-card.base>

</x-layouts.page>

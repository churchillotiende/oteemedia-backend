{{-- Payment Details(Bank Name, Bank Branch, Swift Code,Account Name, Account Number) --}}
{{-- Opening Balance Recognise on Account to be ommitted --}}
<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{!! $supplier?->name ?? 'Create Supplier' !!}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Suppliers" href="{{ route('suppliers.index') }}" />
            <x-nav.crumbs.active title="Edit" />

        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('suppliers.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="card tab-box">
            <div class="row user-tabs">
                <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                    <ul class="nav nav-tabs nav-tabs-bottom">
                        <li class="nav-item"><a href="#address_info" data-bs-toggle="tab" class="nav-link active">Address Info</a></li>
                        <li class="nav-item"><a href="#payment_details" data-bs-toggle="tab" class="nav-link">Payment
                                Details</a></li>
                        <li class="nav-item"><a href="#sales_tax_settings" data-bs-toggle="tab" class="nav-link">Sales
                                Tax Settings</a></li>
                        <li class="nav-item"><a href="#additional_info" data-bs-toggle="tab" class="nav-link">Additional
                                Info</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="address_info">
                <form class="row gap-1"wire:submit.prevent="submit">
                    <div class="row">

                    </div>
                    <div class="row">

                        <div class="col-md-6">
                            <x-form.input label="Company Name" placeholder="Company Name" wire:model="company_name" name="company_name" type="text" />
                        </div>

                        <div class="col-md-6">
                            <x-form.select label="Currency" placeholder="Currency" wire:model="currency" name="currency">
                                <option value="" disabled>Select Currency</option>
                                <option value="KSH">KSH</option>
                                <option value="USD">USD</option>
                                <option value="EURO">EURO</option>
                                <option value="GBP">GBP</option>
                                <option value="JPY">JPY</option>
                                <option value="CHF">CHF</option>
                                <option value="AUD">AUD</option>
                                <option value="CAD">CAD</option>
                                <option value="NZD">NZD</option>
                                <option value="MXN">MXN</option>
                                <option value="HKD">HKD</option>
                                <option value="SGD">SGD</option>
                                <option value="TWD">TWD</option>
                                <option value="PHP">PHP</option>
                            </x-form.select>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-md-6">
                                    <x-form.input label="Job Title" placeholder="Job Title" wire:model="job_title" name="job_title" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="Main Phone" placeholder="Main Phone" wire:model="phone_number" name="phone_number" type="number" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-md-6">
                                    <x-form.input label="Email" placeholder="Email" wire:model="email" name="email" type="email" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="Work Phone" placeholder="Work Phone" wire:model="work_phone" name="work_phone" type="number" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <h3>Address Details</h3>
                        <div class="col-md-12">
                            <form class="row gap-1" wire:submit.prevent="submit">
                                <div class="row">
                                    <div class="col-md-6">
                                        <x-form.textarea label="Billed From" placeholder="Billed From" wire:model="billed_from" name="billed_from" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-form.textarea label="Shipped To" placeholder="Shipped To" wire:model="shipped_to" name="shipped_to" type="shipped_to" />
                                    </div>
                                </div>
                        </div>
                    </div>
                    <x-card.base>
                        <div class="row">
                            <div class="col-md-12">
                                <x-action.button type="submit" text="Save" />
                            </div>
                        </div>
                    </x-card.base>
                </form>
            </div>

            <div class="tab-pane fade" id="payment_details">
                <form class="row gap-1" wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <x-form.select label="Bank" placeholder="Bank" wire:model.live.debounce.750ms="bank_id" name="bank_id">
                                        <option value="-1">--Select Bank--</option>
                                        @foreach ($banks as $bank)
                                            <option value="{{ $bank->id }}">{{ $bank?->name }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>

                                <div class="col-md-6">
                                    <x-form.select label="Bank branch" placeholder="Bank branch" wire:model="branch_id" name="branch_id">
                                        <option value="-1">--Select Branch--</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch?->branch_name }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <x-form.input label="Account Name" placeholder="Account Name" wire:model="account_name" name="account_name" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="Account Number" placeholder="Account Number" wire:model="account_number" name="account_number" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-md-6">
                                    <x-form.input label="Billing Rate Level" placeholder="Billing Rate Level" wire:model="billing_rate_level" name="blling_rate_level" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="Credit Limit" placeholder="Credit Limit" wire:model="credit_limit" name="credit_limit" type="number" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <x-form.textarea label="Payment Terms" placeholder="Payment Terms" wire:model="payment_terms" name="payment_terms" />
                        </div>
                    </div>
                    <br>
                    <div class="row mb-3">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-md-12">
                                    <x-form.input label="Print Name on Cheque as " placeholder="Print Name on Cheque as" wire:model="name_on_cheque" name="name_on_cheque" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <x-card.base>
                        <div class="row">
                            <div class="col-md-12">
                                <x-action.button type="submit" text="Save" />
                            </div>
                        </div>
                    </x-card.base>

                </form>
            </div>

            <div class="tab-pane fade" id="sales_tax_settings">
                <form class="row gap-1" wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-md-6">
                                    <x-form.input label="TAX CODE" placeholder="Tax Code" wire:model="tax_code" name="tax_code" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.select label="Country" placeholder="Country" wire:model="country_id" name="country">
                                        <option value="-1" disabled>Select Country</option>
                                        @foreach ($countries as $data)
                                            <option value="{{ $data->id }}">{{ $data->name }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">

                            <div class="row">
                                <div class="col-md-12">
                                    <x-form.input label="Business Number" placeholder="Business Number" wire:model="business_number" name="business_number" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <x-card.base>
                        <div class="row">
                            <div class="col-md-12">
                                <x-action.button type="submit" text="Save" />
                            </div>
                        </div>
                    </x-card.base>
                </form>
            </div>

            <div class="tab-pane fade" id="additional_info">
                <form class="row gap-1" wire:submit.prevent="submit">
                    <div class="row mb-3">
                        <div class="col-md-12">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <x-form.textarea label="Supplier/Service" placeholder="Name of Supplier" wire:model="supplier_type" name="supplier_type" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <x-form.input label="Spouse Name" placeholder="Spouse Name" wire:model="spouse_name" name="spouse_name" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <x-form.input label="Contact's Birthday" placeholder="Contact's Birthday" wire:model="contacts_birthday" name="contacts_birthday"
                                        type="date" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <x-form.input label="Website" placeholder="website" wire:model="website" name="website" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <x-card.base>
                        <div class="row">
                            <div class="col-md-12">
                                <x-action.button type="submit" text="Save" />
                            </div>
                        </div>
                    </x-card.base>

                </form>

            </div>
        </div>
        <br>
        <h4>Import from Excel</h4>
        <form wire:submit.prevent="importExcel">
            <div class="row">
                <div class="col-md-4">
                    <input type="file" wire:model="file" accept=".xlsx,.csv">
                    @error('file')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-2">
                    <x-action.button text="Import" type="submit" />
                </div>
            </div>
        </form>

    </x-card.base>
</x-layouts.page>

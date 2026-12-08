<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Request">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Request" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('leave.requests.view') }}" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <x-card.base>

        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <form action="{{ route('nssfsettings.store') }}" method="POST">
                @csrf

                <!-- Section 1: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="row mb-2" style="display:flex">
                                <div class="col-md-6">
                                    <x-form.select label="Employee ID" type="text" wire:model.live="employee_id">
                                        <option value="-1" disabled>--Select Employee ID--</option>
                                        @foreach ($users as $key => $data)
                                            <option>{{ $data->emp_id }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                                <div class="col-md-6">
                                    <x-form.select label="Name" type="text" wire:model.live="name">
                                        <option value="-1" disabled>--Select Name--</option>
                                        @foreach ($users as $key => $data)
                                            <option>{{ $data->name }}</option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2" style="display:flex">
                            <div class="col-md-6">
                                <x-form.select label="Delegated To" type="text" wire:model.live="delegated_to">
                                    <option value="-1" disabled>--Delegated To--</option>
                                    @foreach ($users as $key => $data)
                                        <option>{{ $data->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-6">
                                <x-form.select label="Leave Type" type="text" wire:model="leave_type" name="leave_type">
                                    <option value="-1" disabled>--Select Leave Type--</option>
                                    @foreach ($leave_types as $key => $data)
                                        <option>{{ $data->name_of_leave_type }}</option>
                                    @endforeach
                                </x-form.select>
                            </div>
                            <div class="col-md-12">
                                <x-form.textarea label="Applicants Comments" wire:model="applicants_comment" name="applicants_comment" />
                            </div>
                        </div>
                        <div class="row mb-2" style="display:flex">
                            <div class="col-md-6">
                                <x-form.input label="Start Date" type="date" wire:model="start_date" name="start_date" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input label="End Date" type="date" wire:model="end_date" name="end_date" />
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <span class="mb-3">
                                    <x-form.input label="No of Days" disabled wire:model="no_of_days" name="no_of_days" /></span>
                                <span>
                            </div>
                            <div class="col-md-6 mt-3">
                                <x-action.button outline='1' text="Calculate" class="btn-sm" wire:click="calculateNoOfDays" /></span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div style="padding-top: 10px;">
                        <x-action.button text="Submit" type="submit" wire:click.prevent="store" />
                    </div>
                </div>
        </div>

        </div>
        </form>

        </div>
        </div>
    </x-card.base>

</x-layouts.page>

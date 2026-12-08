<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Add Admin Leave" />
        </x-slot>
    </x-layouts.page-header>
    <div class="col-md-12 col-sm-6">
        <form action="{{ route('payeesettings.store') }}" method="POST">
            @csrf

            <!-- Section 1: Maximum Allowable Deductions -->
            <div class="row">
                <div class="col-md-6">
                    <div class="col-md-12">
                        <x-form.select label="Select Employee *" wire:model="employee">
                            <option value="" selected disabled>Select Employee</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->name }}" class="text-capitalize">
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </x-form.select>
                    </div>
                    <div class="col-md-12">
                        <x-form.select label="Leave Type *" wire:model="leave_type">
                            <option value="" selected disabled>Select Leave Type</option>
                            <option value="CasualLeave" class="text-capitalize">
                                Casual Leave
                            </option>
                            <option value="MedicalLeave" class="text-capitalize">
                                Medical Leave
                            </option>
                            <option value="LossofPay" class="text-capitalize">
                                Loss of Pay
                            </option>
                        </x-form.select>
                    </div>
                    <div class="form-group">
                        <h4">Leave Period</h4>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>From</label>
                                    <input type="date" class="form-control floating" name="validate_from" wire:model.defer="validate_from">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>To</label>
                                    <input type="date" class="form-control floating" name="validate_to" wire:model.defer="validate_to">
                                </div>
                            </div>
                    </div>
                    <div class="form-group">
                        <x-form.textarea label="Leave Reason" placeholder="Leave Reason" wire:model="leave_reason" name="leave_reason" />
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div style="padding-top: 10px;">
                                <x-action.button text="Submit" type="submit" wire:click.prevent="store()" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
</x-layouts.page>

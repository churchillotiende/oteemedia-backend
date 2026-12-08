<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employees">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Employee Payroll Settings" />
        </x-slot>
    </x-layouts.page-header>

    <div role="dialog">
        <div>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Employee Payroll Settings</h5>
                </div>
                <div class="modal-body">
                    <form action="{{ route('all/employee/store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="col-form-label">Company</label>
                                    <input class="form-control" type="text" id="name" name="company" wire:model.defer="company" placeholder="Company">
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="col-form-label">Employee ID<span class="text-danger">*</span></label>
                                    <input class="form-control" type="email" id="email" name="employee_id" wire:model.defer="employee_id" placeholder="Employee ID">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pay Group</label>
                                    <div class="cal-icon">
                                        <input class="form-control datetimepicker" type="text" id="pay_group" name="pay_group" wire:model.defer="pay_group">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Gender</label>
                                    <select class="select form-control" id="gender" name="gender" wire:model.defer="gender">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-form-label">Phone<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="phone" name="phone" wire:model.defer="phone" placeholder="Phone Number">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="col-form-label">Employee ID <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="employee_id" name="employee_id" wire:model.defer="employee_id" placeholder="Employee ID">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="col-form-label">Company</label>
                                    <select class="select" id="company" name="company" wire:model.defer="company">
                                        <option value="">-- Select --</option>
                                        <option value="Soeng Souy">Soeng Souy</option>
                                        <option value="StarGame Kh">StarGame Kh</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="submit-section">
                            <button wire:click.prevent="store()" class="btn btn-primary submit-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </x-layouts.page-header>

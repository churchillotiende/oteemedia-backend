<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Employees">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Add New Employee" href="/" />
            <x-nav.crumbs.active title="Add Employee" />
        </x-slot>
    </x-layouts.page-header>
    <div class="container">
        <h5 class="modal-title">Add Leave</h5>
        <form action="{{ route('form/leaves/save') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Leave Type <span class="text-danger">*</span></label>
                <select class="select" id="leaveType" name="leave_type" wire:model.defer="leave_type">
                    <option selected disabled>Select Leave Type</option>
                    <option value="Casual Leave 12 Days">Casual Leave 12 Days</option>
                    <option value="Medical Leave">Medical Leave</option>
                    <option value="Loss of Pay">Loss of Pay</option>
                </select>
            </div>
            <input type="hidden" class="form-control" id="user_id" name="user_id" value="{{ Auth::user()->user_id }}">
            <div class="form-group">
                <label>From <span class="text-danger">*</span></label>
                <div class="cal-icon">
                    <input type="text" class="form-control datetimepicker" id="from_date" name="from_date" wire:model.defer="from_date">
                </div>
            </div>
            <div class="form-group">
                <label>To <span class="text-danger">*</span></label>
                <div class="cal-icon">
                    <input type="text" class="form-control datetimepicker" id="to_date" name="to_date" wire:model.defer="to_date">
                </div>
            </div>
            <div class="form-group">
                <label>Leave Reason <span class="text-danger">*</span></label>
                <textarea rows="4" class="form-control" id="leave_reason" name="leave_reason" wire:model.defer="leave_reason"></textarea>
            </div>
            <div class="submit-section">
                <button wire:click.prevent="saveRecord()" type="submit" class="btn btn-primary submit-btn">Submit</button>
            </div>
        </form>
    </div>
    </x-layouts.page-header>

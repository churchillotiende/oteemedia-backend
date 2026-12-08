<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Final Level Leave Approval">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Approval" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check-circle" outline='1' data-bs-toggle="modal" data-bs-target="#approvalLeaveModal" />
            <x-action.back-link href="{{ route('leave.final-approval') }}" title="Back" />
        </x-slot>
    </x-layouts.page-header>

    <!-- Page Content -->
    <x-card.base>
        <!-- Search Filter -->
        <form>
            @csrf
            <div class="row g-2">
                <div class="col-md-6">
                    <x-form.input label="Employee ID" type="text" wire:model.debounce.300ms="employee_id" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="Name" type="text" wire:model.debounce.300ms="name" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="Delegated To" type="text" wire:model.debounce.300ms="delegated_to" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="Leave Type" type="text" wire:model.debounce.300ms="leave_type" />
                </div>
                <div class="col-md-12">
                    <x-form.textarea label="Applicants Comments" wire:model.debounce.300ms="applicants_comment" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="Start Date" type="date" wire:model.debounce.300ms="start_date" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="End Date" type="date" wire:model.debounce.300ms="end_date" />
                </div>
                <div class="col-md-6">
                    <x-form.input label="No of Days" disabled wire:model.debounce.300ms="no_of_days" wire:ignore />
                </div>
            </div>
        </form>
    </x-card.base>

    <!-- Modal -->
    <x-layouts.modal id="approvalLeaveModal" title="Leave Approval" size="md">
        <form class="row g-2" wire:submit.prevent="sendEmails">
            <div class="col-12 mb-3">
                <label for="comment" class="form-label">Comment:</label>
                <textarea class="form-control" id="comment" wire:model.debounce.300ms="approver_comment"></textarea>
            </div>
            <div class="col-12 d-flex justify-content-center gap-2">
                <x-action.button wire:click="approveLeave" text="Approve" icon="fa-solid fa-check-circle" />
                <x-action.button wire:click="declineLeave" text="Decline" icon="fa-solid fa-times-circle" />
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>

<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Salary Advance Request">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Salary Advance Request" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check-circle" outline='1' data-bs-toggle="modal" data-bs-target="#approvalLeaveModal" />
            <x-action.back-link href="{{ route('salary-advances.list') }}" />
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
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="row" style="display:flex">
                                <div class="col-md-6">
                                    <x-form.input label="Employee ID" type="text" wire:model.live="employee_id" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="Name" type="text" wire:model.live="name" />
                                </div>
                            </div>

                            <div class="row mt-3 mb-2">
                                <div class="col-md-6">
                                    <span class="mb-3">
                                        <x-form.input label="Amount" wire:model="amount" /></span>
                                    <span>
                                </div>
                                <div class="col-md-6">
                                    <span class="mb-3">
                                        <x-form.input type="date" label="Date" wire:model="date" /></span>
                                    <span>
                                </div>
                            </div>

                            <div class="row" style="display:flex">
                                <div class="col-md-12">
                                    <x-form.textarea label="Applicants Comments" wire:model="applicants_comment" />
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
    <x-layouts.modal id="approvalLeaveModal" title="Leave Approval" size="md">
        <form class="row g-2" wire:submit.prevent="sendEmails">
            <div class="col-12">
                <!-- Comment Field -->
                <div class="mb-3">
                    <label for="comment" class="form-label">Comment:</label>
                    <textarea class="form-control" id="comment" wire:model="approver_comment"></textarea>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-center gap-2">
                <!-- Approve Button -->
                <x-action.button wire:click="approveLeave" text="Approve" icon="fa-solid fa-check-circle" />

                <!-- Decline Button -->
                <x-action.button wire:click="declineLeave" text="Decline" icon="fa-solid fa-times-circle" />

                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            </div>
        </form>
    </x-layouts.modal>

</x-layouts.page>

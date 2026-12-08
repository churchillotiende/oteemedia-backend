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
            <x-nav.crumbs.active title="Disable" />
        </x-slot>

        <x-slot:actions>
            <x-action.button text="{{ $deactivated ? 'Enable' : 'Disable' }}" class="btn-sm" outline="1" icon="{{ $deactivated ? 'fa-solid fa-check' : 'fa-solid fa-ban' }}"
                data-bs-toggle="modal" data-bs-target="#disableEmployeeModal" />

            <x-action.back-link href="{{ route('employees.view-employees') }}" />
        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <form action="{{ route('all/employee/store') }}">
            <div class="row" x-data="{ tab: 0 }">
                <div class="col-md-12 form-section pb-2" x-show="tab ==0">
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
                            <x-form.input label="Gender" wire:model="gender" name="gender" />
                        </div>
                        <div class="col-md-6">
                            <x-form.input label="Marital Status" wire:model="marital_status" name="marital_status" />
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
            </div>

        </form>
    </x-card.base>
    <x-layouts.modal id="disableEmployeeModal" title="{{ $deactivated ? 'Enabling Employee' : 'Disabling Employee' }}" size="md">
        <form class="row g-2" wire:submit.prevent="sendEmails">
            <div class="col-12">
                <!-- Comment Field -->
                <div class="mb-3">
                    <label for="comment" class="form-label">Comment:</label>
                    <textarea class="form-control" id="comment" wire:model="reason_for_disabling"></textarea>
                </div>
                <div class="mb-3">
                    <x-form.input type="date" id="date" wire:model="date" />
                </div>
            </div>
            <div class="col-12 d-flex justify-content-center gap-2">
                <div class="col-12 col-md-6 d-flex align-items-end p-2">
                    <div class="col-12 col-md-4 col-lg-3 d-flex">
                        <label class="custom_check">
                            <input type="checkbox" wire:model.live="deactivated" />
                            <span class="checkmark"></span>
                        </label>
                        <div class="px-4 pt-1 text-nowrap d-flex flex-column">
                            <span>{{ $deactivated ? 'Disabled' : 'Disable Employee' }}</span>
                        </div>
                    </div>
                </div>

                <x-action.button class="btn-sm" color="secondary" text="Cancel" data-bs-dismiss="modal" />
            </div>
        </form>
    </x-layouts.modal>

</x-layouts.page>

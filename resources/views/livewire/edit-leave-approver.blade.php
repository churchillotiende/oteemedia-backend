<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Add Leave Approver">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Approver" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link class="btn-sm" text="Back" icon="fa-solid fa-check" href="{{ route('leave.approvers') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="py-2 rounded gap-2">
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search Employee" />
            </div>
            <div class="row">
                <div id="" class=" py-2 col-md-4">
                    <x-form.input wire:model="employee" name="employee" />
                </div>
                <div class="col-md-3">
                    <x-form.select label="Request" wire:model="request">
                        <option disabled value="-1">--Select Request--</option>
                        <option value="Leave">Leave</option>
                        <option value="Salary Advance">Salary Advance</option>
                    </x-form.select>
                    <x-form.select label="Approval Level" wire:model="approval_level">
                        <option disabled value="-1">--Select Approval Level--</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </x-form.select>
                    <x-form.select label="Is this the Final Approver ?" wire:model="final_approver">
                        <option value="YES">YES</option>
                        <option value="NO">NO</option>
                    </x-form.select>
                    <x-form.textarea label="Comments" wire:model="comments" />
                </div>
                <div class="col-md-3">
                    <x-form.select label="Approver Department" wire:model="approver_department">
                        <option disabled value="-1">--Select Department--</option>
                        @foreach ($departments as $key => $data)
                            <option value="{{ $data->name }}">{{ $data->name }}</option>
                        @endforeach
                    </x-form.select>
                    <x-form.select label="Approver ID" wire:model.live="approver_id">
                        <option disabled value="-1">--Select Approver ID--</option>
                        @foreach ($approver_ids as $key => $data)
                            <option value="{{ $data->id }}">{{ $data->id }}</option>
                        @endforeach
                    </x-form.select>
                    <x-form.select label="Approver Name" wire:model.live="approver_name">
                        <option disabled value="-1">--Select Name--</option>
                        @foreach ($approver_ids as $key => $data)
                            <option value="{{ $data->name }}">{{ $data->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="row">
                    <div style="padding-top: 10px;">
                        <x-action.button text="Submit" type="submit" wire:click.prevent="store" />
                    </div>
                </div>
            </div>
        </div>
    </x-card.base>
</x-layouts.page>

<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>
    <div class="content container-fluid">

        <x-layouts.page-header title="Leave">
            <x-slot:breadcrumbs>
                <x-nav.crumbs.link title="Home" href="/" />
                <x-nav.crumbs.active title="Leave" />
            </x-slot>
            <x-slot:actions>
                <x-action.button class="btn-sm" text="Approve" icon="fa-solid fa-check" wire:click="approveLeave({{ $leave->id }})" />
                <x-action.back-link class="btn-sm" text="Back" icon="fa-solid fa-check" href="{{ route('admin.leaves') }}" />
            </x-slot>
        </x-layouts.page-header>
        <x-card.base>
            <div class="col-md-12 col-sm-6">
                <form action="#" method="POST">
                    @csrf

                    <!-- Section 1: Maximum Allowable Deductions -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <x-form.select label="Employee" wire:model="employee">
                                        <option value="" selected disabled>Select Employee</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->name }}" class="text-capitalize">
                                                {{ $employee->name }}
                                            </option>
                                        @endforeach
                                    </x-form.select>
                                </div>
                                <div class="col-md-6">
                                    <x-form.select label="Leave Type" wire:model="leave_type">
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
                            </div>
                            <div class="form-group">
                                <h4>Leave Period</h4>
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
                                <x-form.select label="Leave Status" wire:model="status">
                                    <option value="Pending" class="text-capitalize">
                                        Pending
                                    </option>
                                    <option value="Approved" class="text-capitalize">
                                        Approved
                                    </option>
                                    <option value="Declined" class="text-capitalize">
                                        Declined
                                    </option>
                                </x-form.select>
                            </div>
                            <div class="form-group">
                                <x-form.textarea label="Leave Reason" placeholder="Leave Reason" wire:model="leave_reason" name="leave_reason" />
                            </div>
                            <div class="form-group">
                                <div class="row mb-2">
                                    <div style="padding-top: 10px;">
                                        <x-action.button text="Final Approval" wire:click.prevent="update()" />
                                    </div>
                                </div>
                            </div>

                            <div hidden class="form-group">
                                <div class="row">
                                    <div style="padding-top: 10px;">
                                        <x-action.button text="Submit" wire:click.prevent="update()" />
                                    </div>
                                </div>
                            </div>
                        </div>
                </form>
                <x-card.base>
                    {{-- <h4>Approvals</h4>
                        <x-data.table>
                            <x-slot:thead>
                                <th>#</th>
                                <th>Approved By </th>
                                </x-slot>
                                <x-slot:tbody>
                                    @forelse ($leave->approvals as $item)
                                    <tr>
                                        <td>{{$item->id}}</td>
                        <td>{{ $item->approvedBy?->first_name }} {{ $item->approvedBy?->surname }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">
                                This Leave has not been approved.
                            </td>
                        </tr>
                        @endforelse
                        </x-slot:tbody>
                        </x-data.table> --}}
                </x-card.base>
        </x-card.base>
</x-layouts.page>

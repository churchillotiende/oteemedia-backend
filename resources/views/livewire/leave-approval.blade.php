<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Add Approver">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Approver" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link class="btn-sm" text="Back" icon="fa-solid fa-check" href="{{ route('leave.approvers') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="py-2 rounded gap-2">
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by Employee id" />
            </div>
            <div class="row">
                <div id="" class=" py-2 col-md-4">
                    <x-card.base>
                        <x-data.table>
                            <x-slot:thead>
                                <th>
                                    <input type="checkbox" wire:model="selectAll" wire:click="toggleSelectAll" />
                                </th>
                                <th>
                                    Employee ID
                                </th>
                                <th>
                                    Employee Name
                                </th>
                                <!-- Add other leave-related permissions as needed -->
                            </x-slot:thead>
                            <x-slot:tbody>
                                @foreach ($users as $data)
                                    <tr>
                                        <td>
                                            <input type="checkbox" id="employee-{{ $data->id }}" wire:model="selectedEmployees.{{ $data->id }}" value="{{ $data->id }}"
                                                wire:click="toggleSelectedEmployees" />
                                            <label for="employee-{{ $data->id }}" class="custom_check"></label>
                                        </td>
                                        <td>{{ $data->emp_id }}</td>
                                        <td>{{ $data->name }}</td>
                                    </tr>
                                @endforeach
                            </x-slot:tbody>
                        </x-data.table>
                    </x-card.base>
                </div>
                <div class="col-md-3">
                    <x-form.select class="mb-2" label="Request" wire:model="request" name="request">
                        <option value="">--Select Request--</option>
                        <option value="Leave">Leave</option>
                        <option value="Salary Advance">Salary Advance</option>
                    </x-form.select>
                    <x-form.select class="mb-2" label="Approval Level" wire:model="approval_level" name="approval_level">
                        <option value="-1">--Select Approval Level--</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </x-form.select>
                    <x-form.select class="mb-2" label="Is this the Final Approver ?" wire:model="final_approver" name="final_approver">
                        <option value="">--Select--</option>
                        <option value="YES">YES</option>
                        <option value="NO">NO</option>
                    </x-form.select>
                    <x-form.textarea class="mb-2" label="Comments" wire:model="comments" name="comments" />
                </div>
                <div class="col-md-3">

                    <x-form.select class="mb-2" label="Approver ID" wire:model.live="approver_id" name="approver_id">
                        <option value="">--Select Approver ID--</option>
                        @foreach ($approver_ids as $key => $data)
                            <option value="{{ $data->id }}">{{ $data->emp_id }}</option>
                        @endforeach
                    </x-form.select>
                    <x-form.select class="mb-2" label="Approver Name" wire:model.live="approver_name" name="approver_name">
                        <option value="">--Select Name--</option>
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

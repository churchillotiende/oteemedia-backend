<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Entitlement">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Entitlement" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('leave.entitlements.view') }}" />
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
                                                <input type="checkbox" id="employee-{{ $data->id }}" wire:model="selectedEmployees.{{ $data->id }}"
                                                    value="{{ $data->id }}" wire:click="toggleSelectedEmployees" />
                                                <label for="employee-{{ $data->id }}" class="custom_check"></label>
                                            </td>
                                            <td>{{ $data->emp_id }}</td>
                                            <td>{{ $data->name }}</td>
                                        </tr>
                                    @endforeach
                                </x-slot:tbody>
                            </x-data.table>
                            <x-nav.pagination>
                                {{ $users->links() }}
                            </x-nav.pagination>
                        </x-card.base>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="row" style="display:flex;margin-bottom:10px">
                                <div class="col-md-6">
                                    {{-- <x-form.select label="Leave Period" type="text" wire:model="leave_period">
                                            <option value="-1" disabled>--Select Leave Period--</option>
                                            @foreach ($leave_periods as $key => $data)
                                            <option value="{{ $data->leave_period_name }}">
                                        {{ $data->leave_period_name }}</option>
                                        @endforeach
                                        </x-form.select> --}}
                                    <x-form.select label="Leave Period" type="text" wire:model.live="leave_period_id" name="leave_period_id">
                                        <option value="-1" disabled>--Select Leave Period--</option>
                                        @foreach ($leave_periods as $period)
                                            <option value="{{ $period->id }}">
                                                {{ $period->leave_period_name }}
                                            </option>
                                        @endforeach
                                    </x-form.select>

                                </div>
                                <div class="col-md-6">
                                    <x-form.select label="Leave Type" type="text" wire:model="selected_leave_type" name="selected_leave_type">
                                        <option value="-1" disabled>--Select Leave type--</option>
                                        @if (!empty($leave_types))
                                            @foreach ($leave_types as $leaveType)
                                                <option value="{{ $leaveType }}">{{ $leaveType }}</option>
                                            @endforeach
                                        @endif
                                    </x-form.select>
                                </div>
                                <div class="col-row" style="margin-top:20px;">
                                    <div class="col-md-12">
                                        <input class="form-check-input" type="checkbox" value="" id="exampleCheckbox" wire:model.live="previous_leave_balance">
                                        <label class="form-check-label" for="exampleCheckbox">
                                            Calculate Previous Leave Balance
                                        </label>
                                    </div>
                                    <div class="col-md-12" style="margin-top:20px;">
                                        <x-form.input type="date" label="Carry Over Expiry Date" wire:model.live="carry_over_expiry_date" min="{{ date('Y-m-d') }}" />
                                    </div>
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
        {{-- <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table class="table table-striped custom-table datatable">
                            <thead>
                                <div class="form-group">
                                    <div hidden class="row col-md-8">
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-sm btn-successs btn-block"> Refresh
                                            </button>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="reset" class="btn border btn-sm btn-block"> + New </button>
                                        </div>
                                        <div class="col-md-2">
                                            <button style="color:#fff" class="btn btn-warning btn-sm btn-block"> Delete
                                            </button>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="reset" class="btn border  btn-sm btn-block"> Export </button>
                                        </div>
                                    </div>
                                    <div hidden class="col-md-2">
                                        <label>
                                            <input class="" type="checkbox" name="myCheckbox" />Use old NSSF
                                            Rates[Kshs 200 by Employee and Kshs 200 by Employer]

                                        </label>
                                    </div>
                                </div>
                                <tr>
                                    <th>First Lower Limit</th>
                                    <th>First Upper Limit</th>
                                    <th>Second Lower Limit</th>
                                    <th class="text-nowrap">Lower Limit Employer Contribution</th>
                                    <th class="text-nowrap">Lower Limit Employee Contribution</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($nssfs as $nssf)
                                <tr>
                                    <td>{{ number_format($nssf->first_lower_limit) }}</td>
            <td>
                {{ number_format($nssf->first_upper_limit) }}</td>
            <td>{{ number_format($nssf->second_lower_limit) }}</td>
            <td>{{ number_format($nssf->first_employer_contribution) }}</td>
            <td>{{ number_format($nssf->first_employee_contribution) }}</td>
            <x-data.td-action-dropdown class="text-right">
                <div class="dropdown dropdown-action">
                    <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('nssfsettings.edit', $nssf->id) }}" />
                    <x-data.td-action-link icon="fa-solid fa-remove" title="Delete" href="#" wire:click="delete({{$nssf->id}})" onclick="return confirm('Are you sure to want to delete it?')" />
                </div>
                </div>
            </x-data.td-action-dropdown>
            </tr>
            @endforeach
            </tbody>
            </table>
            </div>
            </div> --}}
        </div>
    </x-card.base>

</x-layouts.page>

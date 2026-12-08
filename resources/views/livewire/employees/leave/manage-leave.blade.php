<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Request">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Request" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('leave.requests.view') }}" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <x-card.base>

        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <form>
                @csrf

                <!-- Section 1: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="row mb-3" style="display:flex">

                                <div class="col-md-12">
                                    <x-form.select2 id="employeeSelect" label="Delegated To" type="text" wire:model.live="delegated_to" name="delegated_to">
                                        <option value="-1" disabled>--Delegated To--</option>
                                        @foreach ($users as $key => $data)
                                            <option>{{ $data->name }}</option>
                                        @endforeach
                                    </x-form.select2>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <x-form.select2 id="leaveTypeSelect" label="Leave Type" type="text" wire:model.live="leave_type" name="leave_type">
                                        <option value="-1" disabled>--Select Leave Type--</option>
                                        @foreach ($leave_entitlements as $key => $data)
                                            <option>{{ $data->leave_type }}</option>
                                        @endforeach
                                    </x-form.select2>
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="Number of Remaining Days" type="text" wire:model.live="number_of_remaining_days" />
                                </div>

                            </div>

                            <div class="row mb-3" style="display:flex">
                                <div class="col-md-6">
                                    <x-form.input label="Start Date" type="date" wire:model="start_date" min="{{ \Carbon\Carbon::tomorrow()->toDateString() }}" />
                                </div>
                                <div class=" col-md-6">
                                    <x-form.input label="End Date" type="date" wire:model="end_date" min="{{ \Carbon\Carbon::tomorrow()->toDateString() }}" />
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <x-form.textarea label="Applicants Comments" wire:model="applicants_comment" name="applicants_comment" />
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <span class="mb-3">
                                        <x-form.input label="No of Days" disabled wire:model="no_of_days" /></span>
                                    <span>
                                </div>
                                <div class="col-md-6 mt-3">
                                    <x-action.button outline='1' text="Calculate" class="btn-sm" wire:click="calculateNoOfDays" /></span>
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

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Disable selecting today's date
            var today = new Date().toISOString().split('T')[0];
            document.getElementById("start_date").setAttribute("min", today);
            document.getElementById("end_date").setAttribute("min", today);
        });
    </script>
@endpush

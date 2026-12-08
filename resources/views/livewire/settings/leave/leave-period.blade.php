<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leave Period">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leave Period" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('leave.periods.view') }}" />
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
                                    <x-form.input label="Leave Period Name" type="text" wire:model="leave_period_name" name="leave_period_name" />
                                </div>
                                <div class="col-md-6">
                                    <x-form.input label="Start Date" type="date" wire:model="leave_period_start_date" name="leave_period_start_date" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <x-form.input label="End Date" type="date" wire:model="leave_period_end_date" name="leave_period_end_date" />
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="col-row">
                            <x-form.select label="Status" wire:model="leave_period_status" name="leave_period_status">
                                <option value="-1">Select Status</option>
                                <option value="Open">Open</option>
                                <option value="Closed">Closed</option>
                            </x-form.select>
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

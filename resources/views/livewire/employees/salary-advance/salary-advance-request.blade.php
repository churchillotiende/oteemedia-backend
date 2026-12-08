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
            <x-action.back-link href="{{ route('salary-advances.list') }}" />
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
                    <div class="col-md-6">
                        <div class="form-group">

                            <div class="row mt-3 mb-2">
                                <div class="col-md-6">
                                    <span class="mb-3">
                                        <x-form.input label="Amount" wire:model.live="amount" type="number" step="0.01" name="amount" /></span>
                                    <span>
                                </div>
                                <div class="col-md-6">
                                    <span class="mb-3">
                                        <x-form.input type="date" label="Date" wire:model="date" name="date" /></span>
                                    <span>
                                </div>
                            </div>

                            <div class="row" style="display:flex">
                                <div class="col-md-12">
                                    <x-form.textarea label="Applicants Comments" wire:model="applicants_comment" name="applicants_comment" />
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

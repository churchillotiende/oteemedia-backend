<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>
    <x-layouts.page-header title="Payroll">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Pension Settings" />
        </x-slot>
    </x-layouts.page-header>
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header" hidden>
            <div class="row align-lists-center">
                <div class="col">
                    <h3 class="page-title">Pension Settings</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item active">Pension Settings</li>
                    </ul>
                </div>

            </div>
        </div>
        <!-- /Page Header -->

        <!-- Search Filter -->
        <div class="col-md-12 col-sm-6">
            <form action="#" method="POST">
                @csrf

                <!-- Section 1: Maximum Allowable Deductions -->
                <div class="row">
                    <div class="col-md-6">
                        <h4>Employer Contribution</h4>
                        <div>
                            Contribution type
                        </div>
                        <div class="form-group form-focus select-focus">
                            <select class="select floating">
                                <option value=""> -- Select -- </option>
                                <option value="">Employee</option>
                                <option value="1">Manager</option>
                            </select>
                            <label class="focus-label">Role</label>
                        </div>
                        <div>
                            Maximum Contribution
                        </div>
                        <div class="form-group form-focus">
                            <input type="text" class="form-control floating" name="employee_id">
                            <label class="focus-label">0.00</label>
                        </div>

                        <div class="form-group form-focus">
                            <input type="text" class="form-control floating" name="employee_id">
                            <label class="focus-label">0.00</label>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-success btn-block"> Save </button>
                                </div>
                                <div class="col-md-6">
                                    <button type="reset" class="btn btn-danger btn-block"> Clear </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Market Interest Rates -->
                    <div class="col-md-6">
                        <h4>Employer Contribution</h4>
                        <label>
                            <input type="checkbox" name="myCheckbox"> Less Employee Nssf Amount
                        </label>

                    </div>
                </div>
            </form>

        </div>
        <!-- Search Filter -->
        {{-- message --}}
        {{-- <div class="row staff-grid-row">
                @foreach ($users as $lists)
                <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-3">
                    <div class="profile-widget">
                        <div class="profile-img">
                            <a href="{{ url('employee/profile/'.$lists->user_id) }}" class="avatar"><img src="{{ URL::to('/assets/images/'. $lists->avatar) }}" alt="{{ $lists->avatar }}" alt="{{ $lists->avatar }}"></a>
                        </div>
                        <div class="dropdown profile-action">
                            <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="{{ url('all/employee/view/edit/'.$lists->user_id) }}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                <a class="dropdown-item" href="{{url('all/employee/delete/'.$lists->user_id)}}"onclick="return confirm('Are you sure to want to delete it?')"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                            </div>
                        </div>
                        <h4 class="user-name m-t-10 mb-0 text-ellipsis"><a href="profile.html">{{ $lists->name }}</a></h4>
                        <div class="small text-muted">{{ $lists->position }}</div>
                    </div>
                </div>
                @endforeach
            </div> --}}
    </div>
    <!-- /Page Content -->

    </div>
    <!-- /Page Wrapper -->
</x-layouts.page>

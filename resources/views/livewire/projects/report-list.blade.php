<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Reports">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Report List" />
        </x-slot>

    </x-layouts.page-header>

    <div>
        <div class="card tab-box">
            <div class="row user-tabs">
                <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                    <ul class="nav nav-tabs nav-tabs-bottom">
                        <li class="nav-item"><a href="#project" data-bs-toggle="tab" class="nav-link active">Project
                                Report</a></li>
                        <li class="nav-item"><a href="#task" data-bs-toggle="tab" class="nav-link">Task
                                Report</a></li>
                        <li class="nav-item"><a href="#timesheet" data-bs-toggle="tab" class="nav-link">Timesheet
                                Report</a></li>
                        <li class="nav-item"><a href="#budget" data-bs-toggle="tab" class="nav-link">Budget
                                Report</a></li>
                        <li class="nav-item"><a href="#asset" data-bs-toggle="tab" class="nav-link">Asset
                                Report</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="tab-content">

            <div id="project" class="pro-overview tab-pane fade show active">
                <div class="row">
                    <div class="col-md-2 offset-md-10">
                        <!-- Move the select input to the right side -->
                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" wire:click='downloadProjectReportPdf'>Download Pdf</a>
                            <a class="dropdown-item" wire:click='sendProjectReportEmail'>Send Email</a>
                        </div>
                    </div>
                    <div class="col-md-12" style="margin-top: 20px">
                        <div class="table-responsive">
                            <table class="table table-striped table-nowrap custom-table mb-0 datatable">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Donor</th>
                                        <th>Partner</th>
                                        <th>Thematic Area</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($projects as $item)
                                        <tr>
                                            <td>{{ $item->name }}</td>
                                            <td>
                                                <ul>
                                                    @foreach ($item->donors as $donor)
                                                        <li>{{ $donor->name }}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>
                                                <ul>
                                                    @foreach ($item->partners as $partner)
                                                        <li>{{ $partner->name }}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>
                                                <ul>
                                                    @foreach ($item->thematicAreas as $thematicArea)
                                                        <li>{{ $thematicArea->title }}</li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td>{{ $item->status }}</td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="task">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-striped table-nowrap custom-table mb-0 datatable">
                                <thead>
                                    <tr>
                                        <th>Project Name</th>
                                        <th>Task Name</th>
                                        <th>Description</th>
                                        <th>Status</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tasks as $item)
                                        <tr>
                                            <td>{{ $item->project->name }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->description }}</td>
                                            <td>{{ $item->status }}</td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="timesheet">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-striped table-nowrap custom-table mb-0 datatable">
                                <thead>
                                    <tr>
                                        <th>Employee Name</th>
                                        <th>Project Name</th>
                                        <th>Total Time Spent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($timesheet as $item)
                                        <tr>
                                            <td>{{ $item['employee_name'] }}</td>
                                            <td>{{ $item['project_name'] }}</td>
                                            <td>{{ $item['total_duration'] }}</td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="budget">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-striped table-nowrap custom-table mb-0 datatable">
                                <thead>
                                    <tr>
                                        <th>Project Name</th>
                                        <th>Reference Number</th>
                                        <th>Amount</th>

                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($budgets as $item)
                                        <tr>
                                            <td>{{ $item->project->name }}</td>
                                            <td>
                                                {{ $item->reference_number }}
                                            </td>
                                            <td>
                                                {{ $item->amount }}
                                            </td>

                                            <td>{{ $item->date }}</td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="asset">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-striped table-nowrap custom-table mb-0 datatable">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Model Number</th>
                                        <th>Purchase Date</th>
                                        <th>Warranty</th>
                                        <th>Warranty End</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($assets as $item)
                                        <tr>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->model }}</td>
                                            <td>{{ $item->purchase_date }}</td>
                                            <td>{{ $item->warrenty_duration }}</td>
                                            <td>{{ $item->warrenty_end_date }}</td>
                                            <td>{{ $item->purchase_amount }}</td>
                                            <td>{{ $item->status }}</td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-layouts.page>

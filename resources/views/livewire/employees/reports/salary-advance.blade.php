<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Salary Advance Report">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Advance Report" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" wire:click="exportExcel" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" wire:click="exportPdf" />
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="#" />

        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <div class="row g-1 mb-3">

            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by employee id" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live.debounce.750ms="status" placeholder="Type to search">
                    <option value="" selected>-- Select Status --</option>
                    @foreach ($salary_advances as $data)
                        <option value="{{ $data->status }}">{{ $data->status }}</option>
                    @endforeach
                </x-form.select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table mb-0 datatable">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Employee</th>
                                <th>Amount</th>
                                <th>Applicant's Comment</th>
                                <th>First Approver Comment</th>
                                <th>Final Approver Comment</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if (!empty($salary_advances))
                                @foreach ($salary_advances as $items)
                                    <tr>
                                        <td class="id">{{ $items->emp_id }}</td>
                                        <td class="id">{{ $items->name }}</td>
                                        <td>{{ $items->amount }}</td>
                                        <td>{{ $items->applicants_comment }}</td>
                                        <td>{{ $items->first_approver_comment }}</td>
                                        <td class="leave_reason">{{ $items->final_approver_comment }}</td>
                                        <td class="text-center">
                                            <div class="dropdown action-label">
                                                <a class="btn btn-white btn-sm btn-rounded dropdown-bs-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-dot-circle-o text-purple"></i> {{ $items->status }}
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="#"><i class="fa fa-dot-circle-o text-purple"></i> New</a>
                                                    <a class="dropdown-item" href="#"><i class="fa fa-dot-circle-o text-info"></i> Pending</a>
                                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#approve_leave"><i
                                                            class="fa fa-dot-circle-o text-success"></i> Approved</a>
                                                    <a class="dropdown-item" href="#"><i class="fa fa-dot-circle-o text-danger"></i> Declined</a>
                                                </div>
                                            </div>
                </div>
                </td>
                </tr>
                @endforeach
                @endif
                </tbody>
                </table>
            </div>
        </div>
        </div>
        </div>
    </x-card.base>

    </x-layouts.page-header>

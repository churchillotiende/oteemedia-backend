<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Leaves Report">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Leaves Report" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" wire:click="exportExcel" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" wire:click="exportLeavesPdf" />
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="#" />

        </x-slot>
    </x-layouts.page-header>
    <x-card.base>
        <div class="row g-1 mb-3">

            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search by employee id" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live.debounce.750ms="leave_type" placeholder="Type to search">
                    <option value="" selected>-- Select Leave Type --</option>
                    @foreach ($leaveTypes as $data)
                        <option value="{{ $data->leave_type }}">{{ $data->leave_type }}</option>
                    @endforeach
                </x-form.select>
            </div>

            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live.debounce.750ms="created_at" placeholder="Type to search">
                    <option value="" selected>-- Filter by Application Date --</option>
                    @foreach ($leaves as $data)
                        <option value="{{ $data->created_at }}">{{ $data->created_at }}</option>
                    @endforeach
                </x-form.select>
            </div>

            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live.debounce.750ms="status" placeholder="Type to search">
                    <option value="" selected>-- Select Status --</option>
                    @foreach ($statuses as $data)
                        <option value="{{ $data->status }}">{{ $data->status }}</option>
                    @endforeach
                </x-form.select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table mb-0 datatable font-14">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Employee</th>
                                <th>Leave Type</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Remaining Days</th>
                                <th>Leave Reason</th>
                                <th>Application Date</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if (!empty($leaves))
                                @foreach ($leaves as $items)
                                    <tr>
                                        <td class="id">{{ $items->emp_id }}</td>
                                        <td class="id">{{ $items->employee }}</td>
                                        <td class="leave_type">{{ $items->leave_type }}</td>
                                        <td class="from_date">{{ date('d F, Y', strtotime($items->start_date)) }}</td>
                                        <td>{{ date('d F, Y', strtotime($items->end_date)) }}</td>
                                        <td>{{ (int) $items->number_of_days_remaining }}</td>
                                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{{ $items->comments }}</td>
                                        <td>{{ $items->created_at->format('jS F Y') }}</td>
                                        <td>{{ $items?->status ?? 'Pending' }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    <x-nav.pagination>
                        {{ $leaves?->links() }}
                    </x-nav.pagination>
                </div>
            </div>
        </div>
        </div>
    </x-card.base>

    </x-layouts.page-header>

<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Holidays">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Holidays" />
        </x-slot>
        @can('holidays.create')
            <x-slot:actions>
                <x-action.create-link href="{{ route('holiday-form') }}" title="New" />
            </x-slot>
        @endcan
    </x-layouts.page-header>
    <!-- Page Content -->
    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table datatable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Holiday Name </th>
                                <th>Holiday Date</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($holiday as $key => $items)
                                @if ($today_date > $items->date_holiday)
                                    <tr class="holiday-completed">
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $items->name_holiday }}</td>
                                        <td>{{ date('d F, Y', strtotime($items->date_holiday)) }}</td>
                                        <td class="text-right">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="material-icons">more_vert</i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @can('holidays.update')
                                                        <a href="{{ url('/employees/holiday/edit/' . $items->id) }}" class="dropdown-item userUpdate" data-toggle="modal"
                                                            data-id="'.$items->id.'" data-target="#edit_holiday"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                    @endcan
                                                    @can('holidays.delete')
                                                        <button class="dropdown-item" wire:click="confirmDelete({{ $items->id }})" data-bs-toggle="modal"
                                                            data-bs-target="#deleteHoliday"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                                    @endcan
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="6">
                                        No Holidays were found
                                    </td>
                                </tr>
                            @endforelse
                            @foreach ($holiday as $key => $items)
                                @if ($today_date <= $items->date_holiday)
                                    <tr class="holiday-upcoming">
                                        <td hidden class="id">{{ $items->id }}</td>
                                        <td>{{ ++$key }}</td>
                                        <td class="holidayName">{{ $items->name_holiday }}</td>
                                        <td class="holidayDate">{{ $items->date_holiday }}</td>
                                        <td class="text-right">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="material-icons">more_vert</i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a href="{{ url('/employees/holiday/edit/' . $items->id) }}" class="dropdown-item userUpdate" data-toggle="modal"
                                                        data-id="'.$items->id.'" data-target="#edit_holiday"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                    <button class="dropdown-item" wire:click="confirmDelete({{ $items->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#deleteHoliday"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-card.base>
    <x-layouts.modal id="deleteHoliday" title="Are you sure you want to delete the holiday?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>

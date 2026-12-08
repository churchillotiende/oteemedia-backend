<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Financial Periods">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Financial Periods" />
        </x-slot>
        <x-slot:actions>
            @can('financial_periods.create')
                <x-action.create-link href="{{ route('financial-period.edit') }}" />
            @endcan
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Name</th>
                <th>From</th>
                <th>End</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($financialPeriods as $financialPeriod)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $financialPeriod->name }}</td>
                        <td>{{ $financialPeriod->start }}</td>
                        <td>{{ $financialPeriod->end }}</td>
                        <td>
                            @if ($financialPeriod->status == 'open')
                                <span class="badge bg-inverse-success">open</span>
                            @else
                                <span class="badge bg-inverse-danger">closed</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('financial_periods.update')
                                        <a class="dropdown-item" href="{{ route('financial-period.edit', $financialPeriod->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('financial_periods.view')
                                        <a class="dropdown-item" href="{{ route('financial-period.view', $financialPeriod->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>
                                    @endcan
                                    @can('financial_periods.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $financialPeriod->id }})" data-bs-toggle="modal"
                                            data-bs-target="#deleteFinancialPeriod"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No financial periods were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $financialPeriods->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteFinancialPeriod" title="Are you sure you want to delete this financial period?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>

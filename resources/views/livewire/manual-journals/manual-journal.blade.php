<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Manual Journals">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Manual Journals" />
        </x-slot>
        <x-slot:actions>
            @can('manual_journals.create')
                <x-action.create-link href="{{ route('manual-journal.edit') }}" />
            @endcan
            @can('manual_journals.view')
                <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-print" wire:click="downloadExcel" />
                <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-print" wire:click="downloadPDF" />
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
                <th>Reference Number</th>
                <th>Date</th>
                <th>Note</th>
                <th>Debit</th>
                <th>Credit</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($manualJournals as $manualJournal)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $manualJournal->reference_number }}</td>
                        <td>{{ $manualJournal->date }}</td>
                        <td>{{ $manualJournal->notes }}</td>
                        <td>{{ numberFormat($manualJournal->total_debit) }}</td>
                        <td>{{ numberFormat($manualJournal->total_credit) }}</td>

                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    @can('manual_journals.update')
                                        <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('manual-journal.edit', $manualJournal->id) }}" />
                                    @endcan
                                    @can('manual_journals.view')
                                        <x-data.td-action-link icon="fa-solid fa-eye" title="View" href="{{ route('manual-journal.view', $manualJournal->id) }}" />
                                    @endcan
                                    @can('manual_journals.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $manualJournal->id }})" data-bs-toggle="modal"
                                            data-bs-target="#deleteManualJournal"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            No manual journal were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $manualJournals->links() }}
        </x-nav.pagination>
    </x-card.base>
    <x-layouts.modal id="deleteManualJournal" title="Are you sure you want to delete the manual journal?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>

<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Travel List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Travel List" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('travel.create') }}" title="Create Travel" />
            <x-action.button class="btn-sm" text="Send Email" icon="fa-regular fa-envelope" outline='1' wire:click.prevent="sendEmail" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal"
                wire:click.prevent="exportPdf" />
            <x-action.button class="btn-sm" text="Print" icon="fa-solid fa-print" wire:click="#" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Email</th>
                <th>Project Name</th>
                <th>Destination</th>
                <th>Travel Date</th>
                <th>Approval Date</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($travels as $item)
                    <tr>
                        <td onclick="window.location='{{ route('travel.show', $item->id) }}'" style="cursor:pointer">{{ $item->email }}</td>
                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{{ $item->project?->name ? $item->project?->name : 'Null' }}</td>
                        <td>{{ $item->visited_party }}</td>
                        <td>{{ $item->travel_date }}</td>
                        <td>{{ $item->approval_date }}</td>
                        <td>{{ $item->status }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('travel.show', $item->id) }}"><i class="fa-solid fa-eye m-r-5"></i>
                                        View</a>
                                    <a class="dropdown-item" href="{{ route('travel.edit', $item->id) }}"><i class="fa-solid fa-pencil m-r-5"></i>
                                        Edit</a>
                                    <button class="dropdown-item" wire:click="confirmDelete({{ $item->id }})" data-bs-toggle="modal" data-bs-target="#deleteSetting"><i
                                            class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </x-slot:tbody>

        </x-data.table>
    </x-card.base>
    <x-nav.pagination>
        {{ $travels->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteSetting" title="Are you sure you want to delete the Settings?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>

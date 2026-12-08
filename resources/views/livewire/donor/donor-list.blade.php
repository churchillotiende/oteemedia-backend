<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Donor List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Donor List" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('donor.create') }}" title="Create Donor" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal"
                wire:click.prevent="exportPdf" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Thematic Area</th>
                <th>Join Date</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($donors as $item)
                    <tr>
                        <td onclick="window.location='{{ route('donor.edit', $item->id) }}'" style="cursor:pointer">{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone_number }}</td>
                        <td>
                            {{-- {{ $item->thematic_area }} --}}
                            <ul>
                                @foreach ($item->thematicAreas as $thematicArea)
                                    <li>{{ $thematicArea->title }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td>{{ $item->created_at }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('donor.edit', $item->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    {{-- <x-action.button wire:click="confirmDelete({{ $item->id }})" text="Delete" icon="fa-regular fa-trash-can" data-bs-toggle="modal" data-bs-target="#deleteDonor" /> --}}
                                    <a class="dropdown-item" href="#" wire:click="confirmDelete({{ $item->id }})" data-bs-toggle="modal" data-bs-target="#deleteDonor"><i
                                            class="fa-regular fa-trash-can m-r-5"></i>
                                        Delete</a>
                                </div>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </x-slot:tbody>

        </x-data.table>
    </x-card.base>

    <x-nav.pagination>
        {{ $donors->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteDonor" title="Are you sure you want to delete the Donor?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>

<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Asset List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Asset Assignee List" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('asset.assigne-create') }}" title="Assignee Asset" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>User Name</th>
                <th>Asset Name</th>
                <th>Model Number</th>
                <th>Status</th>
                <th>Assigneed Date</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($asset_assignes as $item)
                    <tr>
                        <td>{{ $item->user->first_name }}</td>
                        <td>{{ $item->asset->name }}</td>
                        <td>{{ $item->asset->model }}</td>
                        <td>{{ $item->asset->status }}</td>
                        <td>{{ $item->assigned_date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="#"><i class="fa-solid fa-pencil m-r-5"></i>
                                        Edit</a>
                                    <a class="dropdown-item" wire:click="#" data-bs-toggle="modal" data-bs-target="#deleteAsset"><i class="fa-regular fa-trash-can m-r-5"></i>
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
        {{ $asset_assignes->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteAsset" title="Are you sure you want to delete the Asset?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>

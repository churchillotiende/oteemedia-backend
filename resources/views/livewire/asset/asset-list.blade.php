<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Asset List">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Asset List" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('asset.create') }}" title="Create Asset" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <x-data.table>
            <x-slot:thead>
                <th>Name</th>
                <th>Purchase Date</th>
                <th>Purchase Amount</th>
                <th>Category</th>
                <th class="text-end">Action</th>
            </x-slot>
            <x-slot:tbody>
                @foreach ($assets as $item)
                    <tr>
                        <td style="word-wrap: break-word; white-space: normal; max-width: 300px;">{{ $item->name }}
                        </td>
                        <td>{{ $item->purchase_date }}</td>
                        <td>{{ $item->purchase_amount }}</td>
                        <td>{{ $item?->category }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('asset.edit', $item->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    <a class="dropdown-item" wire:click="confirmDelete({{ $item->id }})" data-bs-toggle="modal" data-bs-target="#deleteAsset"><i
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
        {{ $assets->links() }}
    </x-nav.pagination>

    <x-layouts.modal id="deleteAsset" title="Are you sure you want to delete the Asset?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>

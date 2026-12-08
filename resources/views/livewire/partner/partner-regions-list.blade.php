<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Partner Regions">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Partner Regions" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('partner.create-node') }}" title="Create Node" />
            <x-action.create-link href="{{ route('partner.create-country') }}" title="Create Country" />
        </x-slot>

    </x-layouts.page-header>

    <x-data.table>
        <x-slot:thead>
            <th>Sub-Regional Nodes</th>
            <th>Countries</th>
            <th class="text-end">Action</th>
        </x-slot>
        <x-slot:tbody>
            @foreach ($subRegionNodes as $node)
                <tr>

                    <td onclick="window.location='{{ route('partner.edit-partner-regions', $node->id) }}'" style="cursor:pointer">{{ $node->name }}</td>
                    <td>
                        <ul>
                            @foreach ($node->countries as $country)
                                <li>{{ $country->name }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-end">
                        <div class="dropdown dropdown-action">
                            <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="{{ route('partner.edit-partner-regions', $node->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                {{-- <x-action.button wire:click="confirmDelete({{ $node->id }})" text="Delete" icon="fa-regular fa-trash-can m-r-5" data-bs-toggle="modal" data-bs-target="#deleteNode" /> --}}
                                <a class="dropdown-item" href="#" wire:click="confirmDelete({{ $node->id }})" data-bs-toggle="modal" data-bs-target="#deleteNode"><i
                                        class="fa-regular fa-trash-can m-r-5"></i>
                                    Delete</a>
                            </div>
                        </div>
                    </td>

                </tr>
            @endforeach
        </x-slot>

    </x-data.table>

    <x-layouts.modal id="deleteNode" title="Are you sure you want to delete the Sub-Regional Node?">

        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>

    </x-layouts.modal>

</x-layouts.page>

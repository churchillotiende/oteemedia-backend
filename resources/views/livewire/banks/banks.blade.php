<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Banks">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Banks" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('bank.edit') }}" />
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
                <th>Code</th>
                <th>Swift</th>
                <th>Branches</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($banks as $bank)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $bank->name }}</td>
                        <td>{{ $bank->code }}</td>
                        <td>{{ $bank->swift }}</td>
                        <td>{{ count($bank->bankBranches) }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="{{ route('bank.edit', $bank->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>

                                    <a class="dropdown-item" href="{{ route('bank.view', $bank->id) }}"><i class="fa-solid fa-eye m-r-5"></i> View</a>

                                    <button class="dropdown-item" wire:click="confirmDelete({{ $bank->id }})" data-bs-toggle="modal" data-bs-target="#deleteBank"><i
                                            class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No banks were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $banks->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteBank" title="Are you sure you want to delete the bank?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>

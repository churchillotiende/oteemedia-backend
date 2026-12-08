<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Account Transfers">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Account Transfers" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('account-transfer.edit') }}" />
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
                <th>From Account</th>
                <th>To Account</th>
                <th>Amount Transfered</th>
                <th>Action</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($accountTransfers as $accountTransfer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $accountTransfer?->name ?? '-' }}</td>
                        <td>{{ $accountTransfer->fromAccount() }}</td>
                        <td>{{ $accountTransfer->toAccount() }}</td>
                        <td>{{ $accountTransfer?->amount ?? 0 }}</td>
                        <td class="">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">

                                    @can('other.update')
                                        <a class="dropdown-item" href="{{ route('account-transfer.edit', $accountTransfer->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    {{-- @can('other.delete') --}}
                                    <button class="dropdown-item" wire:click="confirmDelete({{ $accountTransfer->id }})" data-bs-toggle="modal"
                                        data-bs-target="#deleteaccountTransfer"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    {{-- @endcan --}}
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No transfers have been made
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $accountTransfers->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteaccountTransfer" title="Are you sure you want to delete the bank account?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>

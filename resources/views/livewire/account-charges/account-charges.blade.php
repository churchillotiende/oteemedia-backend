<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Account Charges">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Account Charges" />
        </x-slot>
        <x-slot:actions>
            @can('account_charges.create')
                <x-action.create-link href="{{ route('account-charge.edit') }}" />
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
                <th>Bank Account</th>
                <th>Expense</th>
                <th>Payment Mode</th>
                <th>Payment Date</th>
                <th>Payment Reference</th>
                <th>Amount</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($accountCharges as $accountCharge)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $accountCharge?->bankAccount?->name }}
                        </td>
                        <td>{{ $accountCharge->account?->name }}</td>
                        <td>{{ $accountCharge->payment_mode }}</td>
                        <td>{{ $accountCharge->payment_date }}</td>
                        <td>{{ $accountCharge->payment_reference }}</td>
                        <td>{{ numberFormat($accountCharge->amount) }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('account_charges.update')
                                        <a class="dropdown-item" href="{{ route('account-charge.edit', $accountCharge->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('account_charges.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $accountCharge->id }})" data-bs-toggle="modal"
                                            data-bs-target="#deleteAccountCharge"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No account charges were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $accountCharges->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="deleteAccountCharge" title="Are you sure you want to delete the record?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>

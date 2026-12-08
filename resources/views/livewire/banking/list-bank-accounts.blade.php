<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Bank Accounts">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Bank Accounts" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Account Name</th>
                <th>Bank</th>
                <th>Account Number</th>
                <th>Branch</th>
                <th>Current Balance</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($bankAccounts as $bankAccount)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $bankAccount->account_name }}</td>
                        <td>{{ $bankAccount->bank?->name }}</td>
                        <td>{{ $bankAccount->account_number }}</td>
                        <td>{{ $bankAccount->branch?->branch_name }}</td>
                        <td>{{ $bankAccount?->current_balance ?? 0 }}</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No Bank Accounts were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $bankAccounts->links() }}
        </x-nav.pagination>

    </x-card.base>

    <x-layouts.modal id="deleteBankAccount" title="Are you sure you want to delete the bank account?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>

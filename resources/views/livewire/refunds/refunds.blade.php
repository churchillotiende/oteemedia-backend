<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Refunds">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Refunds" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('refund.edit') }}" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="pb-2 col-md-4 col-xl-3">
            <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to search" />
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Reference No</th>
                <th>Source</th>
                <th>Amount Before Refund</th>
                <th>Amount Refunded</th>
                <th>Amount After Refund</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($refunds as $refund)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $refund->reference_number }}</td>
                        <td>{{ $refund?->source_id }}</td>
                        <td>{{ $refund->amount }}</td>
                        <td>{{ $refund->amount_to_be_refunded }}</td>
                        <td>{{ $refund?->amount_after_refund }}</td>
                        <td>{{ $refund->date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('refund.edit', $refund->id) }}" />
                                    {{-- <x-data.td-action-link icon="fa-solid fa-eye" title="View"
                                        href="{{ route('expense-payment.view', $refund->id) }}" /> --}}
                                    <button class="dropdown-item" wire:click="delete({{ $refund->id }})"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="10">
                            No refunds were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $refunds->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>

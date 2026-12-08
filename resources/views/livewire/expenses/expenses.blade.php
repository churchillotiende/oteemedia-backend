<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Expenses">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Expenses" />
        </x-slot>
        <x-slot:actions>
            <x-action.create-link href="{{ route('expense.edit') }}" />
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-3">
                <x-form.input label="Search" wire:model.live.debounce.750ms="search" placeholder="Type to search" />
            </div>
            <div class="col-md-4">
                <x-form.select label="Filter by supplier" wire:model.live.debounce.750ms="supplier_id">
                    <x-slot:slot>
                        <option val="">-- Select Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </x-slot>
                </x-form.select>
            </div>

            <div class="col-md-2">
                <x-form.select label="Filter by reference" wire:model.live.debounce.750ms="reference_type">
                    <x-slot:slot>
                        <option val="">-- Select reference type--</option>
                        @foreach (['INVOICE', 'VOUCHER', 'RECEIPT', 'PROJECT'] as $val)
                            <option value="{{ $val }}">{{ $val }}</option>
                        @endforeach
                    </x-slot>
                </x-form.select>
            </div>
        </div>
        <br>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Reference No</th>
                <th>Supplier</th>
                <th>Reference Type</th>
                <th>Reference No.</th>
                <th>Amount</th>
                <th>Paid</th>
                <th>Date</th>
                <th>Due Date</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($expenses as $expense)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $expense->reference_number }}</td>
                        <td>{{ $expense->supplier?->name }}</td>
                        <td>{{ $expense->reference_type }}</td>
                        <td>{{ $expense->document_reference_number }}</td>
                        <td>{{ number_format($expense->amount) }}</td>
                        <td>{{ number_format($expense->expense_payments_sum_amount) }}</td>
                        <td>{{ $expense->date }}</td>
                        <td>{{ $expense->due_date }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @if ($expense->reference_type != 'opening_balance')
                                        <x-data.td-action-link icon="fa-solid fa-pencil" title="Edit" href="{{ route('expense.edit', $expense->id) }}" />
                                    @endif
                                    <button class="dropdown-item" wire:click="delete({{ $expense->id }})"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                </div>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="10">
                            No expenses were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $expenses->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>

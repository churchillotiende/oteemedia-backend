<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Journal Entries">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Journal Entries" />
        </x-slot>
        <x-slot:actions>
            @can('grants.export')
                <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" outline='1' wire:click.prevent="exportExcel" />
            @endcan
            <a href="{{ route('manual-journal.edit') }}" class="btn btn-sm btn-primary">Manual Journal</a>
        </x-slot>

    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-1">

            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to Search" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="Date" wire:model.live="date" name="date" type="date" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Supplier" wire:model.live="supplierId" name="supplierId" type="number">
                    <option value="-1">--Select Supplier --</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Journal" wire:model.live="journalId" name="journalId" type="number">
                    <option value="-1">--Select Journal --</option>
                    @foreach ($journals as $journal)
                        <option value="{{ $journal->code }}">{{ $journal?->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
        </div>
        <x-data.table>
            <x-slot:thead>
                <th>Date</th>
                <th>Reference Number</th>
                <th>Entered by</th>
                <th>Approved by</th>
                <th>Supplier</th>
                <th>Journal</th>
                <th>Credit</th>
                <th>Debit</th>
                <th>Status</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction?->transaction_date }}</td>
                        <td>{{ $transaction->reference_number }}</td>
                        <td>{{ $transaction->user->first_name }} {{ $transaction->user->surname }}</td>
                        <td>{{ $transaction->approver?->name }} {{ $transaction->approver?->surname }}</td>
                        <td>{{ $transaction->supplier?->name }}</td>
                        <td>{{ $transaction?->transaction_type }}</td>
                        <td>{{ numberFormat($transaction->credit) }}</td>
                        <td>{{ numberFormat($transaction->debit) }}</td>
                        <td>
                            @if ($transaction->isPosted)
                                <span class="badge bg-success">Posted</span>
                            @else
                                <span class="badge bg-warning text-dark">Non-Posted</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No Jounal Entries were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $transactions->links() }}
        </x-nav.pagination>

    </x-card.base>
</x-layouts.page>

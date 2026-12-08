<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Manual Journal">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Manual Journal" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('manual-journals.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <h4>Journal Details</h4>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Journal Number
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $manualJournal->reference_number }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Date
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $manualJournal->date }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Note
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ $manualJournal->notes }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Debit
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ numberFormat($manualJournal->total_debit) }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 col-md-4 py-2">
                        Credit
                    </div>
                    <div class="col-8 col-md-8 py-2">
                        {{ numberFormat($manualJournal->total_credit) }}
                    </div>
                </div>
            </div>
        </div>
    </x-card.base>
    <br>
    <div class="py-2"></div>
    <x-card.base>
        <h4>Journal Items</h4>
        <x-data.table>
            <x-slot:thead>
                <th>#</th>
                <th>Account</th>
                <th>Debit</th>
                <th>Credit</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($manualJournal->items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->account?->name }}</td>
                        <td>{{ numberFormat($item->debit) }}</td>
                        <td>{{ numberFormat($item->credit) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No Items were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>
    </x-card.base>
</x-layouts.page>

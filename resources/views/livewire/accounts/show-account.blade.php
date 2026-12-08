<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            @can('do-partner-actions')
                <x-oteelabs.nav.partner-side />
            @else
                <x-oteelabs.nav.side />
            @endcan
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $account?->name }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Account" href="{{ route('knowledgebase.policies') }}" />
            <x-nav.crumbs.active title="View" />
        </x-slot>
        <x-slot:actions>
            @can('accounts.export')
                <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" outline='1' wire:click.prevent="exportExcel" />
                <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-file-pdf" outline='1' wire:click.prevent="exportPdf" />
            @endcan
            <x-action.back-link href="{{ route('accounts.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row gap-1">
        <div class="row g-1">

            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Type to Search" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="Start Date" wire:model.live="startDate" name="startDate" type="date" />
            </div>

            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="End Date" wire:model.live="endDate" name="endDate" type="date" />
            </div>
        </div>
        <x-card.base>
            <x-data.table>
                <x-slot:thead>
                    <th>Reference Number</th>
                    <th>Transaction Date</th>
                    <th>Transaction Type</th>
                    <th>Debit</th>
                    <th>Credit</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($account?->transactions as $transaction)
                        <tr>

                            <td>{{ $transaction?->reference_number }}</td>
                            <td>{{ $transaction?->transaction_date }}</td>
                            <td>{{ $transaction?->transaction_type }}</td>
                            <td>{{ $transaction?->debit }}</td>
                            <td>{{ $transaction?->credit }}</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                No transactions were found </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>

    </main>
</x-layouts.page>

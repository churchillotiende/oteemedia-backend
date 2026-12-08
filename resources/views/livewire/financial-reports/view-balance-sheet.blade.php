<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Reports">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Balance Sheet" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-print" wire:click="printBalanceSheetExcel" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-print" wire:click="printBalanceSheetPDF" />
            <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal" />

        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <form wire:submit.prevent="submit">
                <div class="row">
                    <div class="col-md-4">
                        <x-form.input type="date" label="Balance Sheet as at:" wire:model.live.debounce.750ms="date" />
                    </div>
                    {{-- <div class="pt-4 col-md-4">
                        <x-action.button text="Search" type="submit" />
                    </div> --}}
                </div>
            </form>
        </x-card.base>
        <div class="py-2"></div>

        <x-card.base>
            <div class="pb-2 col-md-4 col-xl-3">
                <h4>Balance Sheet as at: {{ $date }} </h4>
            </div>
        </x-card.base>
        <div class="py-2"></div>

        <!-- Assets Section -->
        <x-card.base>
            <div class="bg-primary p-2">
                <h4 class="text-white">ASSETS</h4>
            </div>
            <x-data.table>
                <x-slot:thead>
                    <th>Account Types</th>
                    <th>{{ $date }}</th>
                    <th>{{ $oneYearPrev }}</th>
                </x-slot>
                <x-slot:tbody>
                    <!-- Current Assets -->
                    <tr class="font-weight-bold">
                        <td colspan="3">Current Assets</td>
                    </tr>
                    <tr>
                        <td>Accounts Receivable</td>
                        <td>{{ numberFormat($accountsReceivableValue) }}</td>
                        <td>{{ numberFormat($accountsReceivableOneYearPrevValue) }}</td>
                    </tr>
                    <tr>
                        <td>Inventory</td>
                        <td>{{ numberFormat($currentAssetsValue) }}</td>
                        <td>{{ numberFormat($currentAssetsOneYearPrevValue) }}</td>
                    </tr>
                    <tr>
                        <td>Bank</td>
                        <td>{{ numberFormat($bankValue) }}</td>
                        <td>{{ numberFormat($bankOneYearPrevValue) }}</td>
                    </tr>
                    <tr class="font-weight-bold">
                        <td>Total Current Assets</td>
                        <td>{{ numberFormat($totalCurrentAssets) }}</td>
                        <td>{{ numberFormat($totalOneYearPrevCurrentAssets) }}</td>
                    </tr>

                    <!-- Non-Current Assets -->
                    <tr class="font-weight-bold">
                        <td colspan="3">Non-Current Assets</td>
                    </tr>
                    <tr>
                        <td>Property, Plant, and Equipment</td>
                        <td>{{ numberFormat($noncurrentAssetsValue) }}</td>
                        <td>{{ numberFormat($noncurrentAssetsOneYearPrevValue) }}</td>
                    </tr>
                    <tr class="font-weight-bold">
                        <td>Total Non-Current Assets</td>
                        <td>{{ numberFormat($totalNonCurrentAssets) }}</td>
                        <td>{{ numberFormat($totalNonCurrentAssetsOneYearPrevValue) }}</td>
                    </tr>

                    <!-- Total Assets -->
                    <tr class="font-weight-bold">
                        <td>Total Assets</td>
                        <td>{{ numberFormat($totalCurrentAssets + $totalNonCurrentAssets) }}</td>
                        <td>{{ numberFormat($totalOneYearPrevCurrentAssets + $totalNonCurrentAssetsOneYearPrevValue) }}</td>
                    </tr>
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>

        <div class="py-2"></div>

        <!-- Liabilities Section -->
        <x-card.base>
            <div class="bg-primary p-2">
                <h4 class="text-white">LIABILITIES</h4>
            </div>
            <x-data.table>
                <x-slot:thead>
                    <th>Account Types</th>
                    <th>{{ $date }}</th>
                    <th>{{ $oneYearPrev }}</th>
                </x-slot>
                <x-slot:tbody>
                    <!-- Current Liabilities -->
                    <tr class="font-weight-bold">
                        <td colspan="3">Current Liabilities</td>
                    </tr>
                    <tr>
                        <td>Accounts Payable</td>
                        <td>{{ numberFormat($accountsPayableValue) }}</td>
                        <td>{{ numberFormat($accountsPayableOneYearPrevValue) }}</td>
                    </tr>
                    {{-- <tr>
                    <td>Short-Term Loans</td>
                    <td>{{ numberFormat($shortTermLoans) }}</td>
                    <td>{{ numberFormat($shortTermLoansOneYearPrev) }}</td>
                </tr> --}}
                    <tr class="font-weight-bold">
                        <td>Total Current Liabilities</td>
                        <td>{{ numberFormat($totalCurrentLiabilities) }}</td>
                        <td>{{ numberFormat($totalOneYearPrevCurrentLiabilities) }}</td>
                    </tr>

                    <!-- Non-Current Liabilities -->
                    <tr class="font-weight-bold">
                        <td colspan="3">Non-Current Liabilities</td>
                    </tr>
                    {{-- <tr>
                    <td>Long-Term Loans</td>
                    <td>{{ numberFormat($longTermLoans) }}</td>
                    <td>{{ numberFormat($longTermLoansOneYearPrev) }}</td>
                </tr> --}}
                    <tr class="font-weight-bold">
                        <td>Total Non-Current Liabilities</td>
                        <td>{{ numberFormat($totalNonCurrentLiabilities) }}</td>
                        <td>{{ numberFormat($totalOneYearPrevValueNonCurrentLiabilities) }}</td>
                    </tr>

                    <!-- Total Liabilities -->
                    <tr class="font-weight-bold">
                        <td>Total Liabilities</td>
                        <td>{{ numberFormat($totalCurrentLiabilities + $totalNonCurrentLiabilities) }}</td>
                        <td>{{ numberFormat($totalOneYearPrevCurrentLiabilities + $totalOneYearPrevValueNonCurrentLiabilities) }}</td>
                    </tr>
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>

        <div class="py-2"></div>

        <!-- Equity Section -->
        <x-card.base>
            <div class="bg-primary p-2">
                <h4 class="text-white">EQUITY</h4>
            </div>
            <x-data.table>
                <x-slot:thead>
                    <th>Account Types</th>
                    <th>{{ $date }}</th>
                    <th>{{ $oneYearPrev }}</th>
                </x-slot>
                <x-slot:tbody>
                    <tr>
                        <td>Owner's Equity</td>
                        <td>{{ numberFormat($equityValue) }}</td>
                        <td>{{ numberFormat($equityOneYearPrevValue) }}</td>
                    </tr>
                    <tr class="font-weight-bold">
                        <td>Total Equity</td>
                        <td>{{ numberFormat($totalEquityValue) }}</td>
                        <td>{{ numberFormat($totalEquityOneYearPrevValue) }}</td>
                    </tr>
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>

        <div class="py-2"></div>

        <!-- Total Liabilities and Equity -->
        <x-card.base>
            <div class="bg-primary p-2">
                <h4 class="text-white">TOTAL LIABILITIES AND EQUITY</h4>
            </div>
            <x-data.table>
                <x-slot:thead>
                    <th>Description</th>
                    <th>{{ $date }}</th>
                    <th>{{ $oneYearPrev }}</th>
                </x-slot>
                <x-slot:tbody>
                    <tr class="font-weight-bold">
                        <td>Total Liabilities and Equity</td>
                        <td>{{ numberFormat($totalCurrentLiabilities + $totalNonCurrentLiabilities + $totalEquityValue) }}</td>
                        <td>{{ numberFormat($totalOneYearPrevCurrentLiabilities + $totalOneYearPrevValueNonCurrentLiabilities + $totalEquityOneYearPrevValue) }}</td>
                    </tr>
                </x-slot:tbody>
            </x-data.table>
        </x-card.base>

</x-layouts.page>

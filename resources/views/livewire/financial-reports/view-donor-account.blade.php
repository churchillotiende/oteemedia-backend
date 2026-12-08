<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Donor Account">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="View Donor" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-file-excel" outline='1' wire:click.prevent="exportToExcel" />
            <x-action.back-link href="{{ route('donor-reports') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row g-1">
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Project" wire:model.live="projectId" name="projectId" type="number">
                    <option value="-1">--Select Project --</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}">{{ $project?->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Donor Budget Code" wire:model.live="subProjectId" name="subProjectId" type="number">
                    <option value="-1">--Select Budget Code --</option>
                    @foreach ($subProjects as $project)
                        <option value="{{ $project->id }}">{{ $project?->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Code" wire:model.live="system_code_id" name="system_code_id" type="number">
                    <option value="-1">--Select Code --</option>
                    @foreach ($codes as $code)
                        <option value="{{ $code->id }}">{{ $code?->name }}</option>
                    @endforeach
                </x-form.select>
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="Start Date" wire:model.live="startDate" name="startDate" type="date" />
            </div>

            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.input label="End Date" wire:model.live="endDate" name="endDate" type="date" />
            </div>
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select label="Type" wire:model.live="type" name="type">
                    <option value="">Select Type</option>
                    <option value="cheque">Cheque</option>
                    <option value="cheque">Deposit</option>
                </x-form.select>
                <div>

                </div>
            </div>
            <x-data.table>
                <x-slot:thead>
                    <th>African Biodiversity Network Trust <br>Transaction Detail By Account</th>
                    <th class="px-4 py-2">Type</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Reference Number</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Memo</th>
                    <th class="px-4 py-2">Class</th>
                    <th class="px-4 py-2 text-right">Amount</th>
                    <th class="px-4 py-2 text-right">Balance</th>
                    <th class="px-4 py-2 text-right">Foreign Amount</th>
                    <th class="px-4 py-2 text-right">Exchange Rate</th>
                    <th class="px-4 py-2 text-right">Foreign Balance</th>
                </x-slot>

                <x-slot:tbody>
                    @foreach ($groups as $groupName => $projectGroups)
                        <!-- Group Header -->
                        <tr class="bg-gray-200 font-bold">
                            <td colspan="12" class="px-4 py-2">{{ $groupName }}</td>
                        </tr>

                        @foreach ($projectGroups as $projectId => $subProjectGroups)
                            @php
                                $project = \App\Models\Project::find($projectId);
                            @endphp
                            <!-- Project Transactions Without Sub-Projects -->
                            @if (isset($projectTransactions[$projectId]) && $projectTransactions[$projectId]->isNotEmpty())
                                <tr class="bg-gray-300 font-semibold">
                                    <td colspan="12" class="px-4 py-2" style="padding-left: 10px">
                                        {{ $project->name ?? 'N/A' }}
                                    </td>
                                </tr>

                                @foreach ($projectTransactions[$projectId] as $transaction)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td></td>
                                        <td class="px-4 py-2">{{ $transaction['transaction_type'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['transaction_date'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['reference_number'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['oteelabs_budget_code'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['description'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['class'] ?? '' }}</td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['debit'] ?? 0, 2) }}
                                        </td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['balance'] ?? 0, 2) }}
                                        </td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['dollar_debit'] ?? 0, 4) }}
                                        </td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['conversionRate'] ?? 0, 4) }}
                                        </td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['dollar_debit'] ?? 0, 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            @endif

                            @foreach ($subProjectGroups as $subProjectId => $subProjectTransactions)
                                @php
                                    $subProject = \App\Models\Projects\SubProject::find($subProjectId);
                                @endphp

                                <!-- Check if the transaction type is Grant -->
                                @if (collect($subProjectTransactions)->contains('transaction_type', 'Grant') || collect($subProjectTransactions)->contains('transaction_type', 'Other Income'))
                                    @foreach ($subProjectTransactions as $transaction)
                                        @if ($transaction['transaction_type'] === 'Grant' || $transaction['transaction_type'] === 'Grant')
                                            <!-- Display Donor Information -->
                                            <tr class="bg-gray-300 font-semibold">
                                                <td colspan="12" class="px-4 py-2" style="padding-left: 10px">
                                                    {{ $transaction['donor'] ?? 'N/A' }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <!-- Project Header -->
                                    <tr class="bg-gray-300 font-semibold">
                                        <td colspan="12" class="px-4 py-2" style="padding-left: 10px">
                                            {{ $project ? $project->name : '' }}
                                        </td>
                                    </tr>

                                    <!-- Sub Project Header -->
                                    <tr class="bg-gray-400 font-semibold">
                                        <td colspan="12" class="px-4 py-2" style="padding-left: 20px">
                                            {{ $subProject ? $subProject->name : '' }}
                                        </td>
                                    </tr>
                                @endif

                                <!-- Display SubProject Transactions -->
                                @foreach ($subProjectTransactions as $transaction)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td></td>
                                        <td class="px-4 py-2">{{ $transaction['type'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['transaction_date'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['reference_number'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['name'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['description'] ?? '' }}</td>
                                        <td class="px-4 py-2">{{ $transaction['class'] ?? '' }}</td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['debit'] ?? 0, 2) }}</td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['debit'] ?? 0, 2) }}</td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['dollar_debit'] ?? 0, 4) }}</td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['conversionRate'] ?? 0, 4) }}</td>
                                        <td class="px-4 py-2 text-right">
                                            {{ number_format($transaction['dollar_debit'] ?? 0, 4) }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        @endforeach
                    @endforeach

                    <!-- Overall Totals -->
                    <tr class="bg-gray-500 text-white font-bold">
                        <td colspan="7" class="px-4 py-2 text-right">Grand Total</td>
                        <td class="px-4 py-2 text-right">{{ number_format($grandTotals['debit'], 2) }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($grandTotals['debit'], 2) }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($grandTotals['dollar_debit'], 4) }}</td>
                        <td></td>
                        <td class="px-4 py-2 text-right">{{ number_format($grandTotals['dollar_debit'], 4) }}</td>
                    </tr>
                </x-slot:tbody>
            </x-data.table>
    </x-card.base>
</x-layouts.page>

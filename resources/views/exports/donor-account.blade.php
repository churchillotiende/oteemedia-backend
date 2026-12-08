<div>
    <table>
        <thead>
            <tr>
                <th colspan="12">African Biodiversity Network Trust <br>Transaction Detail By Account</th>
            </tr>
            <tr>
                <th></th>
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
            </tr>

        <tbody>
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
                                <td class="px-4 py-2">{{ $transaction['name'] ?? '' }}</td>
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
                        @if (collect($subProjectTransactions)->contains('transaction_type', 'Grant'))
                            @foreach ($subProjectTransactions as $transaction)
                                @if ($transaction['transaction_type'] === 'Grant')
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
                                    {{ number_format($transaction['balance'] ?? 0, 2) }}</td>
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
        </tbody>
    </table>
    << /div>

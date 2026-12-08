<?php

namespace App\Services\FinancialReports;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DonorAccountService
{
    public function fetchTransactions(array $filters): Collection
    {
        return Transaction::where('donor_id', $filters['donor_id'])
            ->with('conversionRate', 'donor', 'systemCode')
            ->where('credit', '<=', 0)
            ->when(! empty($filters['startDate']), fn (Builder $q) => $q->whereDate('transaction_date', '>=', $filters['startDate']))
            ->when(! empty($filters['endDate']), fn (Builder $q) => $q->whereDate('transaction_date', '<=', $filters['endDate']))
            ->when(! empty($filters['projectId']), fn (Builder $q) => $q->where('project_id', $filters['projectId']))
            ->when(! empty($filters['system_code_id']), fn (Builder $q) => $q->where('system_code_id', $filters['system_code_id']))
            ->when(! empty($filters['type']), fn (Builder $q) => $q->where('type', 'like', "%{$filters['type']}%"))
            ->when(! empty($filters['subProjectId']), fn (Builder $q) => $q->where('sub_project_id', $filters['subProjectId']))
            ->get();
    }

    public function groupAndCalculateTotals(Collection $transactions): array
    {
        $groupedTransactions = $transactions->groupBy('transaction_type')
            ->map(function ($group) {
                return $group->groupBy('project_id')->map(function ($projectGroup) {
                    return $projectGroup->groupBy('sub_project_id');
                });
            });

        $statementOnAccount = [];
        $groupTotals = [];
        $grandTotals = [
            'debit' => 0,
            'credit' => 0,
            'balance' => 0,
            'dollar_debit' => 0,
            'dollar_credit' => 0,
        ];

        $runningTotal = 0;

        foreach ($groupedTransactions as $groupName => $projectGroups) {
            $groupTotal = [
                'debit' => 0,
                'credit' => 0,
                'balance' => 0,
                'dollar_debit' => 0,
                'dollar_credit' => 0,
            ];

            foreach ($projectGroups as $projectId => $subProjectGroups) {
                $projectTotal = [
                    'debit' => 0,
                    'credit' => 0,
                    'balance' => 0,
                    'dollar_debit' => 0,
                    'dollar_credit' => 0,
                ];

                foreach ($subProjectGroups as $subProjectId => $subProjectTransactions) {
                    $subProjectData = [];
                    foreach ($subProjectTransactions as $transaction) {
                        $runningTotal += ($transaction->debit - $transaction->credit);

                        // Handle Cheque or Bill transaction types
                        if (in_array($transaction->type, ['Cheque', 'Bill'])) {
                            $transaction->debit = -$transaction->debit;
                            $transaction->credit = -$transaction->credit;
                        }

                        $conversionRate = $transaction->conversionRate?->conversion_rate ?? 1;

                        $subProjectData[] = [
                            'sub_project_id' => $subProjectId,
                            'project_id' => $projectId,
                            'type' => $transaction->type,
                            'transaction_type' => $transaction->transaction_type,
                            'transaction_date' => $transaction->transaction_date,
                            'reference_number' => $transaction->reference_number,
                            'name' => $transaction->name,
                            'description' => $transaction->description,
                            'class' => $transaction->class,
                            'debit' => $transaction->debit,
                            'credit' => $transaction->credit,
                            'dollar_debit' => $transaction->dollar_debit,
                            'dollar_credit' => $transaction->dollar_credit,
                            'conversionRate' => $conversionRate,
                            'donor' => $transaction->donor->name ?? '',
                            'balance' => $runningTotal,
                            'oteelabs_budget_code' => $transaction->systemCode,
                        ];

                        $groupTotal['debit'] += $transaction->debit;
                        $groupTotal['credit'] += $transaction->credit;
                        $groupTotal['dollar_debit'] += $transaction->dollar_debit;
                        $groupTotal['dollar_credit'] += $transaction->dollar_credit;

                        $projectTotal['debit'] += $transaction->debit;
                        $projectTotal['credit'] += $transaction->credit;
                        $projectTotal['dollar_debit'] += $transaction->dollar_debit;
                        $projectTotal['dollar_credit'] += $transaction->dollar_credit;
                    }

                    $statementOnAccount[$groupName][$projectId][$subProjectId] = $subProjectData;
                }

                $groupTotals[$groupName][$projectId] = $projectTotal;

                $grandTotals['debit'] += $projectTotal['debit'];
                $grandTotals['credit'] += $projectTotal['credit'];
                $grandTotals['dollar_debit'] += $projectTotal['dollar_debit'];
                $grandTotals['dollar_credit'] += $projectTotal['dollar_credit'];
            }
        }

        return [
            'statementOnAccount' => $statementOnAccount,
            'groupTotals' => $groupTotals,
            'grandTotals' => $grandTotals,
        ];
    }
}

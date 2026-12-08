<?php

namespace App\Exports;

use App\Models\Account;
use App\Models\Donor;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ManualJournalEntries implements ToCollection
{
    /**
     * Process and return a collection of manual journal entries.
     */
    public function collection(Collection $rows): Collection
    {
        // Skip the header row and get the data
        $dataRows = $rows->slice(1);

        // Create a collection to store created transactions
        $createdTransactions = collect();

        // Loop through the data rows
        foreach ($dataRows as $row) {
            // Extract donor name, account name, credit, and debit values
            $donor_name = $row[0] ?? null;
            $account_name = $row[1] ?? null;
            $credit = $row[2] ?? 0;
            $debit = $row[3] ?? 0;

            // Find donor ID by name
            $donor = Donor::where('name', $donor_name)->first();
            $donor_id = $donor ? $donor->id : null;

            // Find account ID by name
            $account = Account::where('name', $account_name)->first();
            $account_id = $account ? $account->id : null;

            // Check if valid donor and account IDs are found
            if ($donor_id && $account_id) {
                // Create a new transaction
                $tr_category = TransactionCategory::where('code', 'journal_entry')->first(['id', 'code']);
                $count = Transaction::withTrashed()->count();
                $tno = 'MJ'.($count + 1);
                $transaction = Transaction::create([
                    'reference_number' => $tno,
                    'account_id' => $account_id,
                    'transaction_category_id' => $tr_category->id,
                    'debit' => $debit,
                    'credit' => $credit,
                    'transaction_date' => now(), // Use the current date
                    'transaction_type' => $tr_category->code, // Define a transaction type
                    'transaction_reference' => $count, // Random string for transaction reference
                    'user_id' => auth()->id() ?? 1, // Use the current user ID or fallback
                    'donor_id' => $donor_id,
                    'is_posted' => 'posted', // Default to 'posted'
                ]);

                // Add the created transaction to the collection
                $createdTransactions->push($transaction);
            } else {
                // Log or handle cases where donor or account is not found
                \Log::warning("Invalid donor or account name: Donor - $donor_name, Account - $account_name");
            }
        }

        // Return the collection of created transactions
        return $createdTransactions;
    }
}

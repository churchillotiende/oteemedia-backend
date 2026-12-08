<?php

namespace App\Services\Shared;

use App\Models\Shared\CurrencyConversionRate;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Support\Facades\Auth;

class TransactionService
{
    public function postTransaction($result, $creditAccountId, $debitAccountId, $amount, $code, $supplierId, $approved_by, $donorId, $projectId, $sub_project_id, $type, $description, $name, $class, $currency_conversion_rate_id, $system_code_id)
    {
        $rate = CurrencyConversionRate::query()->first();
        $dollarAmount = $rate ? $rate->conversion_rate * $amount : 0;
        // Retrieve transaction category for grants
        $transactionCategory = TransactionCategory::where('code', $code)->first(['id', 'code']);
        $count = Transaction::withTrashed()->count();
        $rno = $count + 1;
        $tno = 'TR'.$rno;

        // Data for the credit transaction
        $cr_data = [
            'reference_number' => $tno,
            'account_id' => $creditAccountId,
            'transaction_category_id' => $transactionCategory->id,
            'credit' => $amount,
            'dollar_credit' => $dollarAmount,
            'debit' => 0,
            'dollar_debit' => 0,
            'transaction_date' => $result?->date ?? $result?->payment_date,
            'transaction_type' => $transactionCategory->code,
            'transaction_reference' => $result->id,
            'user_id' => Auth::id(),
            'approved_by' => $approved_by,
            'note' => $result->notes,
            'supplier_id' => $supplierId,
            'donor_id' => $donorId,
            'project_id' => $projectId,
            'sub_project_id' => $sub_project_id,
            'type' => $type,
            'memo' => $description,
            'name' => $name,
            'class' => $class,
            '$currency_conversion_rate_id' => $currency_conversion_rate_id,
            'system_code_id' => $system_code_id,
        ];

        // Check if credit transaction already exists
        $existingCreditTransaction = Transaction::where([
            'account_id' => $creditAccountId,
            'transaction_type' => $transactionCategory->code,
            'transaction_reference' => $result->id,
        ])->first();

        $existingCreditTransaction ? $existingCreditTransaction->update($cr_data) : Transaction::create($cr_data);

        // Data for the debit transaction
        $db_data = [
            'reference_number' => $tno,
            'account_id' => $debitAccountId,
            'transaction_category_id' => $transactionCategory->id,
            'debit' => $amount,
            'dollar_debit' => $dollarAmount,
            'credit' => 0,
            'dollar_credit' => 0,
            'transaction_date' => $result?->date ?? $result?->payment_date,
            'transaction_type' => $transactionCategory->code,
            'transaction_reference' => $result->id,
            'user_id' => Auth::id(),
            'approved_by' => $approved_by,
            'note' => $result->notes,
            'supplier_id' => $supplierId,
            'donor_id' => $donorId,
            'project_id' => $projectId,
            'sub_project_id' => $sub_project_id,
            'type' => $type,
            'memo' => $description,
            'name' => $name,
            'class' => $class,
            '$currency_conversion_rate_id' => $currency_conversion_rate_id,
            'system_code_id' => $system_code_id,
        ];

        // Check if debit transaction already exists
        $existingDebitTransaction = Transaction::where([
            'account_id' => $debitAccountId,
            'transaction_type' => $transactionCategory->code,
            'transaction_reference' => $result->id,
        ])->first();

        $existingDebitTransaction ? $existingDebitTransaction->update($db_data) : Transaction::create($db_data);
    }
}

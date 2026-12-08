<?php

use App\Models\Transaction;

function numberFormat($number)
{
    $formattedNumber = number_format($number, 2, '.', ',');

    return $formattedNumber;
}

function double_entry(
    $reference_number,
    $pr_account_id,
    $sec_account_id,
    $transaction_date,
    $opening_balance,
    $entry_type,
    $transaction_category_id,
    $user_id,
    $transaction_type,
    $note,
) {
    $data = [
        'reference_number' => $reference_number,
        'transaction_category_id' => $transaction_category_id,
        'transaction_date' => $transaction_date,
        'user_id' => $user_id,
        'transaction_type' => $transaction_type,
        'note' => $note,
    ];
    $dr_data = $data + [
        'account_id' => $pr_account_id,
        'debit' => $opening_balance,
        'transaction_reference' => $pr_account_id,
    ];
    $cr_data = $data + [
        'account_id' => $sec_account_id,
        'credit' => $opening_balance,
        'transaction_reference' => $sec_account_id,
    ];
    if ($entry_type == 'cr') {
        unset($dr_data['debit'], $cr_data['credit']);
        $dr_data['credit'] = $opening_balance;
        $cr_data['debit'] = $opening_balance;
    }

    Transaction::create($dr_data);
    Transaction::create($cr_data);

    return true;
}

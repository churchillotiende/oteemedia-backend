<?php

namespace App\Services\Shared;

use App\Models\Account;
use App\Models\Shared\CurrencyConversionRate;

class CurrencyConversionService
{
    public function convertKesToDollar($amount, $currency_conversion_rate_id, $account)
    {
        $balance_in_dollars = null;

        if (! empty($currency_conversion_rate_id)) {
            $rate = CurrencyConversionRate::findOrFail($currency_conversion_rate_id);
            $conversion_rate = $rate->conversion_rate;
            $balance_in_dollars = $account->opening_balance * $conversion_rate;
            $account->opening_balance_in_dollars = $balance_in_dollars;
        }

        return $balance_in_dollars;
    }

    public function transferFunds($fromAccount, $toAccount, $currency_conversion_rate_id, $amount)
    {
        if ($currency_conversion_rate_id) {
            $rate = CurrencyConversionRate::findOrFail($currency_conversion_rate_id);
            $conversion_rate = $rate->conversion_rate;
            $fromAccount = Account::query()->findOrFail($fromAccount);
            $toAccount = Account::query()->findOrFail($toAccount);
            $amountToBeTransfered = floatval($conversion_rate * $fromAccount->opening_balance);
            /**Deduct amountToBeTransfered from fromAccount */
            $fromAccount->opening_balance -= $amountToBeTransfered;
            $fromAccount->opening_balance_in_dollars -= $amount;
            /**Add amountToBeTransfered to toAccount */
            $toAccount->opening_balance += $amountToBeTransfered;
            $fromAccount->save();
            $toAccount->save();
        } else {
            $fromAccount = Account::query()->findOrFail($fromAccount);
            $toAccount = Account::query()->findOrFail($toAccount);
            $amountToBeTransfered = floatval($amount);
            /**Deduct amountToBeTransfered from fromAccount */
            $fromAccount->opening_balance -= $amountToBeTransfered;
            /**Add amountToBeTransfered to toAccount */
            $toAccount->opening_balance += $amountToBeTransfered;
            $fromAccount->save();
            $toAccount->save();
        }
    }
}

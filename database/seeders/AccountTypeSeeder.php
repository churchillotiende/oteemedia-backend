<?php

namespace Database\Seeders;

use App\Models\AccountType;
use Illuminate\Database\Seeder;

class AccountTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accountTypes = [
            [
                'name' => 'Current Asset',
                'category' => 'Asset',
                'description' => null,
                'slug' => 'current_asset',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Bank',
                'category' => 'Bank',
                'description' => null,
                'slug' => 'bank',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Accounts Receivable',
                'category' => 'Accounts Receivable',
                'description' => null,
                'slug' => 'accounts_receivable',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Non Current Asset',
                'category' => 'Asset',
                'description' => null,
                'slug' => 'non_current_asset',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Current Liability',
                'category' => 'Liability',
                'description' => null,
                'slug' => 'current_liability',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Non Current Liability',
                'category' => 'Liability',
                'description' => null,
                'slug' => 'non_current_liability',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Equity',
                'category' => 'Equity',
                'description' => null,
                'slug' => 'equity',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Income',
                'category' => 'Income',
                'description' => null,
                'slug' => 'income',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Expense',
                'category' => 'Expense',
                'description' => null,
                'slug' => 'expense',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Other Income',
                'category' => 'Other Income',
                'description' => null,
                'slug' => 'other-income',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Other Expense',
                'category' => 'Other Expense',
                'description' => null,
                'slug' => 'other-expense',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Non-posting',
                'category' => 'Non-posting',
                'description' => null,
                'slug' => 'non-posting',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Cost of Goods Sold',
                'category' => 'Cost of Goods Sold',
                'description' => null,
                'slug' => 'cost-of-goods-sold',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Other Current Asset',
                'category' => 'Other Current Asset',
                'description' => null,
                'slug' => 'other_current_asset',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Fixed Asset',
                'category' => 'Fixed Asset',
                'description' => null,
                'slug' => 'fixed_asset',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Accounts Payable',
                'category' => 'Accounts Payable',
                'description' => null,
                'slug' => 'accounts_payable',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
            [
                'name' => 'Other Current Liability',
                'category' => 'Other Current Liability',
                'description' => null,
                'slug' => 'other_current_liability',
                'has_multiple' => 1,
                'has_opening_balance' => 1,
            ],
        ];
        foreach ($accountTypes as $accountType) {
            AccountType::create(
                $accountType
            );
        }
    }
}

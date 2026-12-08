<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'number' => 1,
                'name' => 'Accounts Payable',
                'account_type' => 'Current Liability',
                'note' => 'Unpaid or unapplied vendor bills or credits',
                'account_type_id' => 3,
                'category_id' => 9,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'payable',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 2,
                'name' => 'Depreciation',
                'account_type' => 'Expense',
                'note' => 'Depreciation of Assets',
                'account_type_id' => 7,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'uncategorized_expense',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 3,
                'name' => 'Uncategorized Income',
                'account_type' => 'Current Asset',
                'note' => 'Income not categorized elsewhere',
                'account_type_id' => 1,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'uncategorized_income',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 4,
                'name' => 'Inventory',
                'account_type' => 'Current Asset',
                'note' => 'Inventory / Stock',
                'account_type_id' => 1,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'stock',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 5,
                'name' => 'VAT',
                'account_type' => 'Current Liability',
                'note' => 'Tax',
                'account_type_id' => 3,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'tax',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 6,
                'name' => 'Cost of Goods Sold - COGS',
                'account_type' => 'Expense',
                'note' => 'Cost of Goods Sold',
                'account_type_id' => 7,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'cog',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 7,
                'name' => 'VAT Withholding',
                'account_type' => 'Current Liability',
                'note' => 'VAT Withholding',
                'account_type_id' => 3,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'withholding_vat',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 8,
                'name' => 'Income Withholding',
                'account_type' => 'Current Liability',
                'note' => 'Income Withholding',
                'account_type_id' => 3,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'withholding_inc',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 9,
                'name' => 'Advance Client Payment',
                'account_type' => 'Current Liability',
                'note' => 'Advanced  Client Payment',
                'account_type_id' => 3,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'adv_pmt',
                'is_manual_journal' => 1,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 10,
                'name' => 'Loan Payable',
                'account_type' => 'Current Liability',
                'note' => 'Loan received for promoting business',
                'account_type_id' => 3,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'loan_payable',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ], [
                'number' => 11,
                'name' => 'Loan Receivable',
                'account_type' => 'Current Asset',
                'note' => 'This is an asset account. If you are the company loaning the money',
                'account_type_id' => 8,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'loan_receivable',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ],
            [
                'number' => 12,
                'name' => 'Retained Earnings',
                'account_type' => 'Equity',
                'note' => 'Retained Earnings',
                'account_type_id' => 5,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'retained_earning',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ],
            [
                'number' => 13,
                'name' => 'Accounts Receivable',
                'account_type' => 'Current Asset',
                'note' => 'Unpaid or unapplied Client invoices and credits',
                'account_type_id' => 1,
                'category_id' => 0,
                'opening_balance' => 0.00,
                'opening_balance_date' => now(),
                'system' => 'receivable',
                'is_manual_journal' => 0,
                'debit' => 0.0000,
                'credit' => 0.0000,

            ],
            // [
            //     'number' => 12,
            //     'name' => 'Loan Interest Payable',
            //     'account_type' => 'Expense',
            //     'note' => 'Interest paid against loan taken',
            //     'account_type_id' => 14,
            //     'category_id' => 0,
            //     'opening_balance' => 0.00,
            //     'opening_balance_date' => now(),
            //     'system' => 'loan_interest_payable',
            //     'is_manual_journal' => 0,
            //     'debit' => 0.0000,
            //     'credit' => 0.0000,

            // ],
            //  [
            //     'number' => 13,
            //     'name' => 'Loan Interest Receivable',
            //     'account_type' => 'Income',
            //     'note' => 'Interest received against loan borrowed',
            //     'account_type_id' => 13,
            //     'category_id' => 0,
            //     'opening_balance' => 0.00,
            //     'opening_balance_date' => now(),
            //     'system' => 'loan_interest_receivable',
            //     'is_manual_journal' => 0,
            //     'debit' => 0.0000,
            //     'credit' => 0.0000,

            // ],
            // [
            //     'number' => 14,
            //     'name' => 'Loan Penalty Payable',
            //     'account_type' => 'Expense',
            //     'note' => 'Penalty originating from loans',
            //     'account_type_id' => 14,
            //     'category_id' => 0,
            //     'opening_balance' => 0.00,
            //     'opening_balance_date' => now(),
            //     'system' => 'loan_penalty_payable',
            //     'is_manual_journal' => 0,
            //     'debit' => 0.0000,
            //     'credit' => 0.0000,

            // ],
            // [
            //     'number' => 15,
            //     'name' => 'Loan Penalty Receivable',
            //     'account_type' => 'Income',
            //     'note' => 'Penalty earned from loan',
            //     'account_type_id' => 13,
            //     'category_id' => 0,
            //     'opening_balance' => 0.00,
            //     'opening_balance_date' => now(),
            //     'system' => 'loan_penalty_receivable',
            //     'is_manual_journal' => 0,
            //     'debit' => 0.0000,
            //     'credit' => 0.0000,

            // ],

        ];
        foreach ($accounts as $account) {
            Account::create(
                $account
            );
        }
    }
}

// Accounts related to "Bank", "Cash", "Imprest", and "Float" are categorized as Current Asset.
// Accounts related to "Reserve" and "Fund" are categorized as Equity.
// Accounts related to "Fixed Asset" and "Fixed Deposit" are categorized as Non Current Asset.
// Other categories such as Current Liability, Expense, Income, and Non Current Liability are assigned based on logical assumptions.

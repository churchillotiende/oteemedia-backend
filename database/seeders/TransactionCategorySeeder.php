<?php

namespace Database\Seeders;

use App\Models\TransactionCategory;
use Illuminate\Database\Seeder;

class TransactionCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactionCategories = [
            [
                'name' => 'Receipt',
                'code' => 'receipt',
                'notes' => null,
            ],
            [
                'name' => 'Purchase of Raw Materials',
                'code' => 'purchase_of_raw_materials',
                'notes' => null,
            ],
            [
                'name' => 'Purchase of Fixed Assets',
                'code' => 'purchase_of_fixed_assets',
                'notes' => null,
            ],
            [
                'name' => 'Transfer',
                'code' => 'transfer',
                'notes' => null,
            ],
            [
                'name' => 'Debit Note',
                'code' => 'debit_note',
                'notes' => null,
            ],
            [
                'name' => 'Credit Note',
                'code' => 'credit_note',
                'notes' => null,
            ],
            [
                'name' => 'Witholding Tax',
                'code' => 'withholding_tax',
                'notes' => null,
            ],
            [
                'name' => 'Grant',
                'code' => 'grant',
                'notes' => null,
            ],
            [
                'name' => 'Sale',
                'code' => 'sale',
                'notes' => null,
            ],
            [
                'name' => 'Loan',
                'code' => 'loan',
                'notes' => null,
            ],
            [
                'name' => 'Wages And Salary',
                'code' => 'wages_and_salary',
                'notes' => null,
            ],
            [
                'name' => 'Expense',
                'code' => 'expense',
                'notes' => null,
            ],
            [
                'name' => 'Asset Depreciation',
                'code' => 'asset_depreciation',
                'notes' => null,
            ],
            [
                'name' => 'Journal Entry',
                'code' => 'journal_entry',
                'notes' => null,
            ],
            [
                'name' => 'End Project',
                'code' => 'end_project',
                'notes' => null,
            ],
            [
                'name' => 'Payment',
                'code' => 'payment',
                'notes' => null,
            ],
            [
                'name' => 'Advance Payment',
                'code' => 'advance_payment',
                'notes' => null,
            ],
            [
                'name' => 'Deposit',
                'code' => 'deposit',
                'notes' => null,
            ],
            [
                'name' => 'Bank Charge',
                'code' => 'bank_charge',
                'notes' => null,
            ],
            [
                'name' => 'Goods Received Note',
                'code' => 'goods_receive_note',
                'notes' => null,
            ],
            [
                'name' => 'Other Income',
                'code' => 'other_income',
                'notes' => null,
            ],
            [
                'name' => 'Account Transfer',
                'code' => 'account_transfer',
                'notes' => null,
            ],
            [
                'name' => 'Account Charge',
                'code' => 'account_charge',
                'notes' => null,
            ],

        ];

        foreach ($transactionCategories as $transactionCategory) {
            TransactionCategory::create(
                $transactionCategory
            );
        }
    }
}

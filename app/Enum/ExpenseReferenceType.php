<?php

namespace App\Enum;

enum ExpenseReferenceType: string
{
    case INVOICE = 'INVOICE';
    case RECEIPT = 'RECEIPT';
    case VOUCHER = 'VOUCHER';
    case BUDGET = 'BUDGET';
    case REQUISITION = 'REQUISITION';
    case PURCHASE_ORDER = 'PURCHASE-ORDER';
}

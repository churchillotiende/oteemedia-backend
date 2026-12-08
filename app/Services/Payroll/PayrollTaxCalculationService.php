<?php

namespace App\Services\Payroll;

class PayrollTaxCalculationService
{
    public static function income_tax(float $taxable_salary): array
    {
        $income_tax = 0.0;
        $tax_relief = 2400.0;
        if ($taxable_salary > 0) {
            $bracket_amt = $taxable_salary;
            $taxable = $taxable_salary - 24_000;
            $taxable = $taxable > 0 ? 24_000 : $bracket_amt;

            $income_tax += ($taxable * 10) / 100;
            $tax_relief = $income_tax;
        }
        if ($taxable_salary > 24_000) {
            $bracket_amt = $taxable_salary - 24_000;
            $taxable = $bracket_amt - 8_333;

            $taxable = $taxable > 0 ? 8_333 : $bracket_amt;

            $income_tax += ($taxable * 25) / 100;
        }
        if ($taxable_salary > 32_333) {
            $bracket_amt = $taxable_salary - 32_333;
            $taxable = $bracket_amt - 467_667;

            $taxable = $taxable > 0 ? 467_667 : $bracket_amt;

            $income_tax += ($taxable * 30) / 100;
        }
        if ($taxable_salary > 500_000) {
            $bracket_amt = $taxable_salary - 500_000;
            $taxable = $bracket_amt - 300_000;

            $taxable = $taxable > 0 ? 300_000 : $bracket_amt;

            $income_tax += ($taxable * 32.5) / 100;
        }
        if ($taxable_salary > 800_000) {
            $taxable = $taxable_salary - 800_000;
            $income_tax += ($taxable * 35) / 100;
        }

        return [$income_tax, $tax_relief];
    }

    /**
     * https://www.nhif.or.ke/employers/
     * https://www.kra.go.ke/news-center/public-notices/1602-insurance-relief-on-contributions-to-national-hospital-insurance-fund-nhif
     */
    public static function nhif(float $gross_salary): array
    {
        $nhif_amount = 0.0;

        if ($gross_salary >= 0 && $gross_salary <= 5_999) {
            $nhif_amount = 150;
        } elseif ($gross_salary >= 6_000 && $gross_salary <= 7_999) {
            $nhif_amount = 300;
        } elseif ($gross_salary >= 8_000 && $gross_salary <= 11_999) {
            $nhif_amount = 400;
        } elseif ($gross_salary >= 12_000 && $gross_salary <= 14_999) {
            $nhif_amount = 500;
        } elseif ($gross_salary >= 15_000 && $gross_salary <= 19_999) {
            $nhif_amount = 600;
        } elseif ($gross_salary >= 20_000 && $gross_salary <= 24_999) {
            $nhif_amount = 750;
        } elseif ($gross_salary >= 25_000 && $gross_salary <= 29_999) {
            $nhif_amount = 850;
        } elseif ($gross_salary >= 30_000 && $gross_salary <= 34_999) {
            $nhif_amount = 900;
        } elseif ($gross_salary >= 35_000 && $gross_salary <= 39_999) {
            $nhif_amount = 950;
        } elseif ($gross_salary >= 40_000 && $gross_salary <= 44_999) {
            $nhif_amount = 1000;
        } elseif ($gross_salary >= 45_000 && $gross_salary <= 49_999) {
            $nhif_amount = 1100;
        } elseif ($gross_salary >= 50_000 && $gross_salary <= 59_999) {
            $nhif_amount = 1200;
        } elseif ($gross_salary >= 60_000 && $gross_salary <= 69_999) {
            $nhif_amount = 1300;
        } elseif ($gross_salary >= 70_000 && $gross_salary <= 79_999) {
            $nhif_amount = 1400;
        } elseif ($gross_salary >= 80_000 && $gross_salary <= 89_999) {
            $nhif_amount = 1500;
        } elseif ($gross_salary >= 90_000 && $gross_salary <= 99_999) {
            $nhif_amount = 1600;
        } elseif ($gross_salary >= 100_000) {
            $nhif_amount = 1700;
        }

        $nhif_relief = $nhif_amount * 0.15;

        return [$nhif_amount, $nhif_relief];
    }

    /**
     * https://www.nssf.or.ke/download/new-nssf-rates-computation-guidelines
     */
    public static function nssf(float $gross_salary): float
    {
        $nssf_amount = 0.0;
        if ($gross_salary <= 6_000) {
            $tier_one = ($gross_salary * 6) / 100;
            $nssf_amount = $tier_one;
        } else {
            $tier_one = 6_000 * 0.06;
            $tier_two = ($gross_salary - 6_000) * 0.06;
            $nssf_amount = $tier_one + $tier_two;
            $nssf_amount = $nssf_amount > 2160 ? 2160 : $nssf_amount;
        }

        return $nssf_amount;
    }
}

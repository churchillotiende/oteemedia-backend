<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employee_payroll_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('company')->nullable();
            $table->string('employee_id')->nullable();
            $table->string('pay_group')->nullable();
            $table->string('pay_type')->nullable();
            $table->string('pay_frequency')->nullable();
            $table->string('payment_mode')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('branch')->nullable();
            $table->string('account_no')->nullable();
            $table->string('salary_type')->nullable();
            $table->string('salary_value')->nullable();
            $table->string('allow_overtime')->nullable();
            $table->string('pay_per_hour')->nullable();
            $table->string('allow_leave_payment')->nullable();
            $table->string('leave_daily_rate')->nullable();
            $table->string('house_type')->nullable();
            $table->string('owner_occupier_interest')->nullable();
            $table->string('housing_value')->nullable();
            $table->string('rent_paid_to_employer')->nullable();
            $table->string('home_ownership_savings_plan')->nullable();
            $table->string('tax_free_renumeration')->nullable();
            $table->string('deduct_paye')->nullable();
            $table->string('deduct_withholding_tax')->nullable();
            $table->string('withholding_tax')->nullable();
            $table->string('pin_no')->nullable();
            $table->string('deduct_nssf')->nullable();
            $table->string('nssf_no')->nullable();
            $table->string('nssf_opening_balance')->nullable();
            $table->string('deduct_nhif')->nullable();
            $table->string('nhif_no')->nullable();
            $table->string('nhif_opening_balance')->nullable();
            $table->string('allow_personal_relief')->nullable();
            $table->string('allow_employer_pension')->nullable();
            $table->string('insurance_relief')->nullable();
            $table->string('car_provided')->nullable();
            $table->string('reg_no')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_payroll_settings');
    }
};

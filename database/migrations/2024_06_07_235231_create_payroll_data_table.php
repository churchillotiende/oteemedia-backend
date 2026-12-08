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
        Schema::create('payroll_data', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('employee_name')->nullable();
            $table->string('basic_salary')->nullable();
            $table->string('year')->nullable();
            $table->string('month')->nullable();
            $table->string('status')->nullable();
            $table->string('employee_id')->nullable();
            $table->string('tax_status')->nullable();
            $table->string('nhif_amount')->nullable();
            $table->string('nssf_amount')->nullable();
            $table->string('emp_id')->nullable();
            $table->string('payee_amount')->nullable();
            $table->string('loan')->nullable();
            $table->string('gross_salary')->nullable();
            $table->string('net_pay')->nullable();
            $table->timestamps();
            $table->decimal('total_deductions_before_tax', 14)->nullable();
            $table->decimal('taxable_pay', 14)->nullable();
            $table->decimal('income_tax', 14)->nullable();
            $table->decimal('nhif_relief', 14)->nullable();
            $table->decimal('tax_relief', 14)->nullable();
            $table->decimal('gross_pay_after_tax', 14)->nullable();
            $table->decimal('total_deductions_after_tax', 14)->nullable();
            $table->double('salary_advance', null, 0)->nullable();
            $table->decimal('total_allowances')->nullable();
            $table->decimal('employer_contribution')->nullable();
            $table->decimal('employee_contribution')->nullable();
            $table->string('job_title')->nullable();
            $table->decimal('housing_levy', 14)->nullable();
            $table->decimal('voluntary_nssf', 14)->nullable();
            $table->decimal('pension', 14)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_data');
    }
};

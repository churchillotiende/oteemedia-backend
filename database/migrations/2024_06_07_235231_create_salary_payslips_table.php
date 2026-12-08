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
        Schema::create('salary_payslips', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('salary_payroll_id')->index();
            $table->unsignedInteger('employee_id')->index();
            $table->decimal('gross_salary', 16)->default(0);
            $table->decimal('taxable_salary', 16)->default(0);
            $table->decimal('nssf', 16)->default(0);
            $table->decimal('gross_income_tax', 16)->default(0);
            $table->decimal('insurance_relief', 16)->default(0);
            $table->decimal('personal_relief', 16)->default(0);
            $table->decimal('net_income_tax', 16)->default(0);
            $table->decimal('nhif', 16)->default(0);
            $table->decimal('net_salary', 16)->default(0);
            $table->string('status', 20)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_payslips');
    }
};

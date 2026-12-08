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
        Schema::create('salaries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('employee_id')->nullable();
            $table->string('pay_group')->nullable();
            $table->string('pay_type')->nullable();
            $table->string('net_salary')->nullable();
            $table->string('basic_salary');
            $table->string('house_allowance')->nullable();
            $table->string('pay_frequency')->nullable();
            $table->string('bank')->nullable();
            $table->string('branch')->nullable();
            $table->string('pay_third_party')->nullable();
            $table->string('third_party_name')->nullable();
            $table->string('third_party_reference')->nullable();
            $table->string('currency')->nullable();
            $table->string('amount')->nullable();
            $table->string('comments')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_type')->nullable();
            $table->string('mode_of_payment')->nullable();
            $table->string('routing_number')->nullable();
            $table->string('routing_amount')->nullable();
            $table->string('current_salary')->nullable();
            $table->string('effective_date')->nullable();
            $table->string('created_by');
            $table->timestamps();
            $table->timestamp('deduct_nhif')->nullable();
            $table->timestamp('deduct_nssf')->nullable();
            $table->timestamp('allow_personal_relief')->nullable();
            $table->timestamp('deduct_payee')->nullable();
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
        Schema::dropIfExists('salaries');
    }
};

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
        Schema::create('nssf_salary_rules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('tier_one_upper_limit')->unsigned()->nullable();
            $table->decimal('tier_one_employee_pc')->unsigned()->nullable();
            $table->decimal('tier_one_employer_pc')->unsigned()->nullable();
            $table->decimal('tier_two_employee_pc')->unsigned()->nullable();
            $table->decimal('tier_two_employer_pc')->unsigned()->nullable();
            $table->decimal('total_amount_cap')->unsigned()->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nssf_salary_rules');
    }
};

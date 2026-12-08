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
        Schema::table('salary_payslips', function (Blueprint $table) {
            $table->decimal('basic_salary', 16)->default(0)->after('salary_payroll_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salary_payslips', function (Blueprint $table) {
            $table->dropColumn('basic_salary');
        });
    }
};

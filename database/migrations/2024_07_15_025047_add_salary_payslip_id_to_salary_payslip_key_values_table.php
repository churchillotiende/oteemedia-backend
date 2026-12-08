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
        Schema::table('salary_payslip_key_values', function (Blueprint $table) {
            $table->unsignedInteger('salary_payslip_id')->nullable()->after('salary_payroll_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salary_payslip_key_values', function (Blueprint $table) {
            $table->dropColumn('salary_payslip_id');
        });
    }
};

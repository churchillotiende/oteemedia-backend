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
        Schema::create('salary_payslip_key_values', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('salary_payroll_id')->nullable()->index();
            $table->unsignedInteger('employee_id')->nullable()->index();
            $table->unsignedInteger('index_no')->nullable()->index();
            $table->string('key')->nullable();
            $table->decimal('amount', 24)->nullable();
            $table->string('type')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_payslip_key_values');
    }
};

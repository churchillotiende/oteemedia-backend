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
        Schema::create('nssf_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lower_limit')->nullable();
            $table->string('upper_limit')->nullable();
            $table->string('deduction_type')->nullable();
            $table->string('deduction')->nullable();
            $table->timestamps();
            $table->decimal('first_lower_limit');
            $table->decimal('first_upper_limit');
            $table->decimal('second_lower_limit');
            $table->decimal('first_employer_contribution');
            $table->decimal('first_employee_contribution');
            $table->decimal('second_employer_contribution')->nullable();
            $table->decimal('second_employee_contribution')->nullable();
            $table->string('deduction_percent')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nssf_settings');
    }
};

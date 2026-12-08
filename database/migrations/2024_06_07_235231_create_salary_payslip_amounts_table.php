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
        Schema::create('salary_payslip_amounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('salary_payslip_id')->index();
            $table->unsignedInteger('salary_structure_amount_id')->index();
            $table->string('name')->nullable();
            $table->string('type', 20)->nullable();
            $table->decimal('amount', 16)->unsigned()->nullable();
            $table->string('amount_type', 20)->nullable();
            $table->boolean('is_taxable')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_payslip_amounts');
    }
};

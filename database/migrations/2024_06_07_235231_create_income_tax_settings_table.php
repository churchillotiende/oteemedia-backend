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
        Schema::create('income_tax_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('company')->nullable();
            $table->string('insurance_relief')->nullable();
            $table->string('nhif_relief')->nullable();
            $table->string('pension_fund')->nullable();
            $table->string('tax_excess_pension')->nullable();
            $table->string('hosp')->nullable();
            $table->string('Ooi_january')->nullable();
            $table->string('Ooi_december')->nullable();
            $table->string('mir_january')->nullable();
            $table->string('mir_february')->nullable();
            $table->string('mir_march')->nullable();
            $table->string('mir_april')->nullable();
            $table->string('mir_may')->nullable();
            $table->string('mir_june')->nullable();
            $table->string('mir_july')->nullable();
            $table->string('mir_august')->nullable();
            $table->string('mir_september')->nullable();
            $table->string('mir_october')->nullable();
            $table->string('mir_november')->nullable();
            $table->string('mir_december')->nullable();
            $table->string('corporation_tax_rate')->nullable();
            $table->string('created_by')->nullable();
            $table->string('date_created')->nullable();
            $table->string('last_updated_by')->nullable();
            $table->string('last_updated_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('income_tax_settings');
    }
};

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
        Schema::create('income_taxes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('nhif_relief', 14)->nullable();
            $table->decimal('pension_fund', 14)->nullable();
            $table->decimal('personal_relief', 14)->nullable();
            $table->decimal('max_allowed_relief', 14)->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->decimal('first_band_threshold', 10)->nullable();
            $table->decimal('second_band_threshold', 10)->nullable();
            $table->decimal('third_band_threshold', 10)->nullable();
            $table->decimal('fourth_band_threshold', 10)->nullable();
            $table->decimal('excess_band_threshold', 10)->nullable();
            $table->decimal('first_band_percentage', 10)->nullable();
            $table->decimal('second_band_percentage', 10)->nullable();
            $table->decimal('third_band_percentage', 10)->nullable();
            $table->decimal('fourth_band_percentage', 10)->nullable();
            $table->decimal('excess_band_percentage', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('income_taxes');
    }
};

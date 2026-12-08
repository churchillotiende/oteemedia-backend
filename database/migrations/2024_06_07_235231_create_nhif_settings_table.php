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
        Schema::create('nhif_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lower_limit')->nullable();
            $table->string('upper_limit')->nullable();
            $table->string('deduction_type')->nullable();
            $table->string('deduction')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->decimal('first_lower_limit', 10)->nullable();
            $table->decimal('first_upper_limit', 10)->nullable();
            $table->decimal('second_lower_limit', 10)->nullable();
            $table->decimal('second_upper_limit', 10)->nullable();
            $table->decimal('third_lower_limit', 10)->nullable();
            $table->decimal('third_upper_limit', 10)->nullable();
            $table->decimal('fourth_lower_limit', 10)->nullable();
            $table->decimal('fourth_upper_limit', 10)->nullable();
            $table->decimal('fifth_lower_limit', 10)->nullable();
            $table->decimal('fifth_upper_limit', 10)->nullable();
            $table->decimal('sixth_lower_limit', 10)->nullable();
            $table->decimal('sixth_upper_limit', 10)->nullable();
            $table->decimal('seventh_lower_limit', 10)->nullable();
            $table->decimal('seventh_upper_limit', 10)->nullable();
            $table->decimal('eighth_lower_limit', 10)->nullable();
            $table->decimal('eighth_upper_limit', 10)->nullable();
            $table->decimal('ninth_lower_limit', 10)->nullable();
            $table->decimal('ninth_upper_limit', 10)->nullable();
            $table->decimal('tenth_lower_limit', 10)->nullable();
            $table->decimal('tenth_upper_limit', 10)->nullable();
            $table->decimal('eleventh_lower_limit', 10)->nullable();
            $table->decimal('eleventh_upper_limit', 10)->nullable();
            $table->decimal('twelve_lower_limit', 10)->nullable();
            $table->decimal('tweleve_upper_limit', 10)->nullable();
            $table->decimal('thirteenth_lower_limit', 10)->nullable();
            $table->decimal('thirteenth_upper_limit', 10)->nullable();
            $table->decimal('fourteenth_lower_limit', 10)->nullable();
            $table->decimal('fourteenth_upper_limit', 10)->nullable();
            $table->decimal('fifteenth_lower_limit', 10)->nullable();
            $table->decimal('fifteenth_upper_limit', 10)->nullable();
            $table->decimal('sixteenth_lower_limit', 10)->nullable();
            $table->decimal('sixteenth_upper_limit', 10)->nullable();
            $table->decimal('first_monthly_premium', 10)->nullable();
            $table->decimal('second_monthly_premium', 10)->nullable();
            $table->decimal('third_monthly_premium', 10)->nullable();
            $table->decimal('fourth_monthly_premium', 10)->nullable();
            $table->decimal('fifth_monthly_premium', 10)->nullable();
            $table->decimal('sixth_monthly_premium', 10)->nullable();
            $table->decimal('seventh_monthly_premium', 10)->nullable();
            $table->decimal('eighth_monthly_premium', 10)->nullable();
            $table->decimal('ninth_monthly_premium', 10)->nullable();
            $table->decimal('tenth_monthly_premium', 10)->nullable();
            $table->decimal('eleventh_monthly_premium', 10)->nullable();
            $table->decimal('tweleveth_monthly_premium', 10)->nullable();
            $table->decimal('thirteenth_monthly_premium', 10)->nullable();
            $table->decimal('fourteenth_monthly_premium', 10)->nullable();
            $table->decimal('fifteenth_premium', 10)->nullable();
            $table->decimal('sixteenth_premium', 10)->nullable();
            $table->decimal('deduction_percent')->nullable();
            $table->string('checkbox')->nullable();
            $table->timestamp('allow_amount_deduction')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nhif_settings');
    }
};

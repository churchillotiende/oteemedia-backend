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
        Schema::create('leave_periods', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('leave_period_name');
            $table->date('leave_period_start_date');
            $table->date('leave_period_end_date');
            $table->string('leave_period_status');
            $table->boolean('used')->default(false);
            $table->softDeletes();
            $table->timestamps();
            $table->unsignedInteger('entitlement_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_periods');
    }
};

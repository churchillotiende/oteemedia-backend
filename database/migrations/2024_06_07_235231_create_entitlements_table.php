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
        Schema::create('entitlements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('employee_id');
            $table->string('name');
            $table->integer('maximum_consecutive_days_taken')->nullable();
            $table->integer('days_allocated')->nullable();
            $table->string('carry_over_expiry_date')->nullable();
            $table->string('leave_type')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->timestamp('previous_leave_balance')->nullable();
            $table->boolean('used')->default(false);
            $table->string('emp_id')->nullable();
            $table->unsignedInteger('leave_period_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entitlements');
    }
};

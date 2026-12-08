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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name_of_leave_type');
            $table->string('code')->nullable();
            $table->integer('maximum_carry_over')->nullable();
            $table->integer('maximum_consecutive_days_taken')->nullable();
            $table->integer('days_earned_per_month')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->integer('maximum_days_borrowed')->nullable();
            $table->timestamp('allow_multiple_entitlements_for_the_same_period')->nullable();
            $table->timestamp('treat_holidays_as_leaves')->nullable();
            $table->string('before_start_date')->nullable();
            $table->unsignedInteger('leave_period_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};

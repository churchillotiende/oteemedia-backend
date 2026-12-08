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
        Schema::create('first_level_approvals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('employee_id');
            $table->string('leave_period');
            $table->string('leave_type');
            $table->string('start_date');
            $table->string('end_date');
            $table->string('no_of_days');
            $table->string('delegated_to');
            $table->string('employee');
            $table->string('leave_reason')->nullable();
            $table->string('status');
            $table->softDeletes();
            $table->timestamps();
            $table->unsignedInteger('leave_id');
            $table->text('approver_comment')->nullable();
            $table->string('emp_id')->nullable();
            $table->unsignedInteger('request_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('first_level_approvals');
    }
};

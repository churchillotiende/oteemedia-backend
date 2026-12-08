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
        Schema::create('leave_approvers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('approver_name');
            $table->integer('approval_level');
            $table->string('final_approver');
            $table->string('approver_department')->nullable();
            $table->text('comments')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->string('request');
            $table->unsignedInteger('employee_id');
            $table->string('employee_name');
            $table->string('emp_id')->nullable();
            $table->string('approver_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_approvers');
    }
};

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
        Schema::create('leaves', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('employee');
            $table->string('leave_type');
            $table->timestamps();
            $table->string('status')->default('pending');
            $table->unsignedInteger('employee_id');
            $table->string('delegated_to')->nullable();
            $table->text('comments')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->integer('no_of_days')->nullable();
            $table->unsignedInteger('first_level_id')->nullable();
            $table->unsignedInteger('final_level_id')->nullable();
            $table->text('approver_comment')->nullable();
            $table->text('final_approver_comment')->nullable();
            $table->string('emp_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};

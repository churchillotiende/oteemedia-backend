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
        Schema::create('advance_first_level_approvals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('employee_id');
            $table->unsignedInteger('request_id');
            $table->string('name');
            $table->string('amount');
            $table->string('applicants_comment')->nullable();
            $table->date('date');
            $table->string('status');
            $table->softDeletes();
            $table->timestamps();
            $table->text('approver_comment')->nullable();
            $table->text('final_approver_comment')->nullable();
            $table->string('emp_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advance_first_level_approvals');
    }
};

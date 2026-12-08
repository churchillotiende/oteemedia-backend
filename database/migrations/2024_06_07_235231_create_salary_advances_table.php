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
        Schema::create('salary_advances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('employee_id');
            $table->string('name');
            $table->double('amount', null, 0);
            $table->string('applicants_comment')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->string('status')->default('pending');
            $table->string('date');
            $table->text('first_approver_comment')->nullable();
            $table->text('final_approver_comment')->nullable();
            $table->string('emp_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_advances');
    }
};

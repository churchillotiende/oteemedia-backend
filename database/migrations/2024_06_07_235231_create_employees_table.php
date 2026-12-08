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
        Schema::create('employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email');
            $table->string('birthDate')->nullable();
            $table->string('employee_id');
            $table->string('company')->nullable();
            $table->string('phone');
            $table->timestamps();
            $table->softDeletes();
            $table->string('national_id');
            $table->string('surname')->nullable();
            $table->timestamp('deactivated_at')->nullable();
            $table->string('emp_id')->nullable();
            $table->text('reason_why_disabled')->nullable();
            $table->string('date_disabled')->nullable();
            $table->unsignedInteger('department_id')->nullable();
            $table->unsignedInteger('designation_id')->nullable();
            $table->unsignedInteger('marital_status_id')->nullable();
            $table->unsignedInteger('gender_id')->nullable();
            $table->unsignedInteger('type_of_employment_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};

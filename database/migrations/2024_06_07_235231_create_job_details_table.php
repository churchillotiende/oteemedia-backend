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
        Schema::create('job_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('job_title')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->text('contract_details')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('employee_id')->index('job_details_employee_id_foreign');
            $table->unsignedBigInteger('position_level_id')->nullable();
            $table->unsignedBigInteger('type_of_employment_id')->nullable();
            $table->unsignedBigInteger('supervisor_id')->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_details');
    }
};

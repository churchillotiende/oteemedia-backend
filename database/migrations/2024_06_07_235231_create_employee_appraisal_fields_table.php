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
        Schema::create('employee_appraisal_fields', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('appraisal_id');
            $table->unsignedInteger('appraisal_field_id');
            $table->text('text_value')->nullable();
            $table->decimal('numeric_value', 14)->nullable();
            $table->string('file_path_value')->nullable();
            $table->string('file_name')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_appraisal_fields');
    }
};

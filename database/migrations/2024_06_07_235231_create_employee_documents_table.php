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
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('front_id')->nullable();
            $table->string('back_of_id')->nullable();
            $table->string('cv')->nullable();
            $table->string('kcse_certficate')->nullable();
            $table->string('kcpe_certficate')->nullable();
            $table->string('other')->nullable();
            $table->unsignedInteger('employee_id');
            $table->softDeletes();
            $table->timestamps();
            $table->string('front_id_path')->nullable();
            $table->string('back_of_id_path')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('kcse_certificate_path')->nullable();
            $table->string('kcpe_certificate_path')->nullable();
            $table->string('other_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_documents');
    }
};

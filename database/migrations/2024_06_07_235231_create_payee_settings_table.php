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
        Schema::create('payee_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('company')->nullable();
            $table->string('lower_limit')->nullable();
            $table->string('upper_limit')->nullable();
            $table->string('deduction')->nullable();
            $table->string('highest_band')->nullable();
            $table->string('tfr_with_housing')->nullable();
            $table->string('tfr_without_housing')->nullable();
            $table->string('validate_from')->nullable();
            $table->string('validate_to')->nullable();
            $table->string('created_by')->nullable();
            $table->string('last_updated_by')->nullable();
            $table->string('last_updated_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payee_settings');
    }
};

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
        Schema::create('salary_payrolls', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('record_no_string')->nullable();
            $table->unsignedInteger('record_no')->nullable();
            $table->string('batch_name')->nullable();
            $table->unsignedSmallInteger('month')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->decimal('gross_total', 16)->nullable();
            $table->decimal('net_total', 16)->nullable();
            $table->string('status')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_payrolls');
    }
};

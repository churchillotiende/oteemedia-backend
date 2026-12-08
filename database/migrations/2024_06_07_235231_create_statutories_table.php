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
        Schema::create('statutories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kra_pin')->nullable();
            $table->string('nssf_number')->nullable();
            $table->string('nhif_number')->nullable();
            $table->unsignedInteger('employee_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statutories');
    }
};

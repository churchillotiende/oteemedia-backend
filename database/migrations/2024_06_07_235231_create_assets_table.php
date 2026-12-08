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
        Schema::create('assets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('model');
            $table->string('warrenty_duration');
            $table->string('status')->nullable();
            $table->string('assigned_status')->nullable();
            $table->date('purchase_date');
            $table->date('current_date');
            $table->string('purchase_amount');
            $table->string('current_amount')->nullable();
            $table->integer('depreciation_rate')->nullable();
            $table->date('warrenty_end_date');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->unsignedBigInteger('account_type_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};

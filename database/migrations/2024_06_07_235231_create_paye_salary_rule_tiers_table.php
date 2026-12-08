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
        Schema::create('paye_salary_rule_tiers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('paye_salary_rule_id');
            $table->decimal('from', 16)->unsigned()->nullable();
            $table->decimal('to', 16)->unsigned()->nullable();
            $table->decimal('amount', 16)->unsigned()->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paye_salary_rule_tiers');
    }
};

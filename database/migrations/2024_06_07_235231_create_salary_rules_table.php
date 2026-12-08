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
        Schema::create('salary_rules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('name_key')->nullable();
            $table->string('type', 20)->nullable();
            $table->decimal('amount', 16)->unsigned()->nullable();
            $table->string('amount_type', 20)->nullable();
            $table->string('deducts_from', 20)->nullable();
            $table->boolean('is_taxable')->default(false);
            $table->decimal('employer_amount', 16)->unsigned()->nullable();
            $table->decimal('cap_limit', 16)->unsigned()->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_rules');
    }
};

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
        Schema::create('employee_fields', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('type', 200);
            $table->unsignedInteger('employee_id');
            $table->unsignedInteger('salary_rule_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->string('name');
            $table->string('amount_type');
            $table->string('deducts_or_adds_from')->nullable();
            $table->decimal('amount', 10);
            $table->boolean('is_taxable')->default(false);
            $table->string('name_key')->nullable();
            $table->string('deducts_from')->nullable();
            $table->decimal('employer_amount', 14)->nullable();
            $table->decimal('cap_limit', 14)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_fields');
    }
};

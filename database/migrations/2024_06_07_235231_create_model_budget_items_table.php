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
        Schema::create('model_budget_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('model_budget_id')->index();
            $table->string('name');
            $table->unsignedInteger('tax_id')->nullable();
            $table->string('tax_method')->nullable();
            $table->decimal('tax_percentage')->nullable();
            $table->decimal('before_tax', 16)->nullable();
            $table->decimal('tax_amount', 16)->nullable();
            $table->decimal('after_tax', 16)->nullable();
            $table->decimal('quantity', 16);
            $table->decimal('unit_price', 16);
            $table->decimal('total', 16);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_budget_items');
    }
};

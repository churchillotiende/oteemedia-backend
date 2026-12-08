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
        Schema::create('model_budgets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('referenceable_id');
            $table->string('referenceable_type');
            $table->decimal('gross_total', 16)->default(0);
            $table->decimal('tax_total', 16)->default(0);
            $table->decimal('net_total', 16)->default(0);
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_budgets');
    }
};

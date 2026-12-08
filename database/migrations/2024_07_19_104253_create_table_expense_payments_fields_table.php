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
        Schema::create('expense_payment_fields', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('expense_payment_id')->nullable();
            $table->string('account_code')->nullable();
            $table->string('account_name')->nullable();
            $table->decimal('amount', 14)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_payment_fields');
    }
};

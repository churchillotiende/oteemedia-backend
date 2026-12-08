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
        Schema::create('expense_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference_number');
            $table->unsignedBigInteger('expense_id');
            $table->date('date')->nullable();
            $table->string('payment_mode')->nullable();
            $table->decimal('amount', 16);
            $table->string('reference')->nullable();
            $table->unsignedBigInteger('account_id')->nullable();
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->boolean('requires_declaration')->default(false);
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('donor_id')->nullable();
            $table->unsignedBigInteger('expense_account')->nullable();
            $table->date('declaration_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_payments');
    }
};

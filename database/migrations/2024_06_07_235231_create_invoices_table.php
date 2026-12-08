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
        Schema::create('invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('client_id')->nullable();
            $table->string('reference_number');
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('tax', 16)->nullable();
            $table->string('tax_type')->nullable();
            $table->string('currency')->nullable()->default('KSH');
            $table->decimal('exchange_rate', 16, 4)->default(1);
            $table->string('title')->nullable();
            $table->decimal('subtotal', 16)->default(0);
            $table->decimal('tax_amount', 16)->default(0);
            $table->decimal('total', 16)->default(0);
            $table->decimal('debit', 16)->default(0);
            $table->decimal('credit', 16)->default(0);
            $table->unsignedBigInteger('bank_account_id')->nullable();
            $table->unsignedBigInteger('generated_by')->nullable();
            $table->string('credit_period')->nullable();
            $table->string('terms')->nullable();
            $table->longText('notes')->nullable();
            $table->enum('status', ['PAID', 'PARTIALY-PAID', 'UNPAID'])->default('UNPAID');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->boolean('is_opening_balance')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

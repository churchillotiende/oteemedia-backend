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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference_no');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('user_id');
            $table->date('order_date')->nullable();
            $table->date('due_date')->nullable();
            $table->decimal('tax', 16)->nullable();
            $table->string('tax_type')->nullable();
            $table->longText('notes')->nullable();
            $table->decimal('subtotal', 16)->nullable();
            $table->decimal('tax_amount', 16)->nullable();
            $table->decimal('total_amount', 16)->nullable();
            $table->boolean('approved_by_accounts')->default(false);
            $table->boolean('approved_by_directors')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};

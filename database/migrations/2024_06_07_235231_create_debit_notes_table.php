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
        Schema::create('debit_notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference_number');
            $table->unsignedBigInteger('client_id')->nullable();
            $table->date('date')->nullable();
            $table->string('tax_type')->nullable();
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->decimal('tax', 16)->nullable();
            $table->decimal('amount', 16)->default(0);
            $table->longText('notes')->nullable();
            $table->decimal('sub_total', 16)->default(0);
            $table->decimal('total_tax', 16)->default(0);
            $table->decimal('total', 16)->default(0);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debit_notes');
    }
};

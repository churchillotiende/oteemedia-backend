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
        Schema::create('withholding_certificates', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference_number');
            $table->unsignedBigInteger('client_id')->nullable();
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->unsignedBigInteger('account_id')->nullable();
            $table->date('certificate_date')->nullable();
            $table->decimal('amount_withheld', 16)->nullable();
            $table->string('certificate_serial_no')->nullable();
            $table->date('payment_date')->nullable();
            $table->string('withholding_certificate')->nullable();
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withholding_certificates');
    }
};

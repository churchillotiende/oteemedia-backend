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
        Schema::create('manual_journal_bank_account_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manual_journal_id');
            $table->unsignedBigInteger('bank_account_id');
            $table->decimal('debit', 16)->default(0);
            $table->decimal('credit', 16)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_journal_bank_account_items');
    }
};

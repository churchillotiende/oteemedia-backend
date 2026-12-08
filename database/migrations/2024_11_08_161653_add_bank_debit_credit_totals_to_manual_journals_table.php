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
        Schema::table('manual_journals', function (Blueprint $table) {
            $table->decimal('total_bank_debit', 10, 2)->nullable();
            $table->decimal('total_bank_credit', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manual_journals', function (Blueprint $table) {
            $table->dropColumn('total_bank_credit');
            $table->dropColumn('total_bank_debit');
        });
    }
};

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
        Schema::table('refunds', function (Blueprint $table) {
            $table->decimal('amount_to_be_refunded', 10, 2)->default(0);
            $table->decimal('amount_after_refund', 10, 2)->default(0);
            $table->dropColumn('client_id');
            $table->unsignedInteger('expense_id')->nullable();
            $table->string('source_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->dropColumn('amount_to_be_refunded');
            $table->unsignedBigInteger('client_id');
            $table->dropColumn('amount_after_refund');
            $table->dropColumn('expense_id');
            $table->dropColumn('source_id');
        });
    }
};

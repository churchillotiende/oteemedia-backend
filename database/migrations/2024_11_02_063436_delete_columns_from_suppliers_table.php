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
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('opening_balance');
        });
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('account_id');
        });
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('opening_balance_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->decimal('opening_balance', 16)->default(0);
            $table->unsignedBigInteger('account_id')->nullable();
            $table->date('opening_balance_date')->nullable();
        });
    }
};

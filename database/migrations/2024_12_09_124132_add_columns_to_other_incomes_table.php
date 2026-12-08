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
        Schema::table('other_incomes', function (Blueprint $table) {
            $table->string('type')->nullable();
            $table->text('description')->nullable();
            $table->string('name')->nullable();
            $table->string('class')->nullable();
            $table->unsignedInteger('currency_conversion_rate_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('other_incomes', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('description');
            $table->dropColumn('name');
            $table->dropColumn('currency_conversion_rate_id');
            $table->dropColumn('class');
        });
    }
};

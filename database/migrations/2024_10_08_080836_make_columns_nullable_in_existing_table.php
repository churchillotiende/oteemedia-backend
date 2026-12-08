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
        Schema::table('assets', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('model')->nullable()->change();
            $table->string('warrenty_duration')->nullable()->change();
            $table->date('purchase_date')->nullable()->change();
            $table->date('current_date')->nullable()->change();
            $table->string('purchase_amount')->nullable()->change();
            $table->date('warrenty_end_date')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('name')->nullable(false)->change();
            $table->string('model')->nullable(false)->change();
            $table->string('warrenty_duration')->nullable(false)->change();
            $table->date('purchase_date')->nullable(false)->change();
            $table->date('current_date')->nullable(false)->change();
            $table->string('purchase_amount')->nullable(false)->change();
            $table->date('warrenty_end_date')->nullable(false)->change();
        });
    }
};

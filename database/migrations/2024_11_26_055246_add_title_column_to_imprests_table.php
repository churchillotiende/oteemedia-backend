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
        Schema::table('imprests', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->unsignedInteger('donor_id')->nullable();
            $table->dropColumn('account_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('imprests', function (Blueprint $table) {
            $table->dropColumn('title');
            $table->dropColumn('donor_id');
            $table->unsignedInteger('account_id')->nullable();
        });
    }
};

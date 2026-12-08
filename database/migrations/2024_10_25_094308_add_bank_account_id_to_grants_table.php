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
        Schema::table('grants', function (Blueprint $table) {
            // Check if the column does not already exist
            if (! Schema::hasColumn('grants', 'bank_account_id')) {
                $table->unsignedBigInteger('bank_account_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grants', function (Blueprint $table) {
            if (Schema::hasColumn('grants', 'bank_account_id')) {
                $table->dropColumn('bank_account_id');
            }
        });
    }
};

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
        Schema::table('travel_requisitions', function (Blueprint $table) {
            $table->decimal('travel_duration')->nullable();
            $table->string('city')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('travel_requisitions', function (Blueprint $table) {
            $table->dropColumn('travel_duration');
            $table->dropColumn('city');
        });
    }
};

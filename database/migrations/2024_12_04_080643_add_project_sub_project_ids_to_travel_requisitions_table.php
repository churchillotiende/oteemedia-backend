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
            $table->unsignedInteger('project_id')->nullable();
            $table->unsignedInteger('sub_project_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('travel_requisitions', function (Blueprint $table) {
            $table->dropColumn('project_id');
            $table->dropColumn('sub_project_id');
        });
    }
};

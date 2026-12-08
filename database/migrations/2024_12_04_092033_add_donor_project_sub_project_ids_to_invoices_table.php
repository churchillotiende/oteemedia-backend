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
        Schema::table('invoices', function (Blueprint $table) {
            $table->unsignedInteger('donor_id')->nullable();
            $table->unsignedInteger('project_id')->nullable();
            $table->unsignedInteger('sub_project_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('donor_id');
            $table->dropColumn('project_id');
            $table->dropColumn('sub_project_id');
        });
    }
};

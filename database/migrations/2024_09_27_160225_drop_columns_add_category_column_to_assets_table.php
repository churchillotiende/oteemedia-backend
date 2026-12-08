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

        $dropped_columns = [

        ];

        foreach ($dropped_columns as $column) {
            Schema::table('assets', function (Blueprint $table) use ($column) {
                $table->dropColumn($column);
            });
        }
        Schema::table('assets', function (Blueprint $table) {
            $table->string('category')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};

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
            'priority',
            'travel_id',
            'has_travel_list',
            'requisition_travel_total',
            'requisition_items_total',
        ];

        foreach ($dropped_columns as $column) {
            Schema::table('requisitions', function (Blueprint $table) use ($column) {
                $table->dropColumn($column);
            });
        }

        Schema::table('requisitions', function (Blueprint $table) {
            $table->integer('requested_by')->nullable()->change();
        });

        Schema::table('requisitions', function (Blueprint $table) {
            $table->integer('supplier_id')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requisitions', function (Blueprint $table) {
            $table->string('requested_by');
            $table->unsignedBigInteger('travel_id')->nullable();
            $table->boolean('has_travel_list')->default(false);
            $table->decimal('requisition_items_total', 16)->default(0);
            $table->decimal('requisition_travel_total', 16)->default(0);
        });

        Schema::table('requisitions', function (Blueprint $table) {
            $table->dropColumn('supplier_id');
        });
    }
};

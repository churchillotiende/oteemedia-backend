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
            $table->decimal('amount', 14)->nullable();
            $table->unsignedBigInteger('travel_id')->nullable();
            $table->unsignedInteger('supplier_id')->nullable();
            $table->string('priority')->nullable();
            $table->decimal('total', 14)->nullable();
            $table->text('note')->nullable();
            $table->string('reference_number')->nullable();
            $table->date('expected_delivery_date')->nullable();
            $table->string('requested_by')->nullable();
            $table->boolean('has_travel_list')->default(false);
            $table->boolean('approved_by_procurement')->default(false);
            $table->boolean('approved_by_accounts')->default(false);
            $table->boolean('approved_by_directors')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('travel_requisitions', function (Blueprint $table) {
            $table->dropColumn('amount');
            $table->dropColumn('total');
            $table->dropColumn('note');
            $table->dropColumn('reference_number');
            $table->dropColumn('expected_delivery_date');
            $table->dropColumn('requested_by');
            $table->dropColumn('has_travel_list');
            $table->dropColumn('approved_by_procurement');
            $table->dropColumn('approved_by_accounts');
            $table->dropColumn('approved_by_directors');
            $table->dropColumn('travel_id');
            $table->dropColumn('priority');
            $table->dropColumn('supplier_id');

        });
    }
};

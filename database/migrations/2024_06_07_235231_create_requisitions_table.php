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
        Schema::create('requisitions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference_no');
            $table->string('requested_by');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('travel_id')->nullable();
            $table->date('date')->nullable();
            $table->string('priority');
            $table->date('expected_delivery_date')->nullable();
            $table->boolean('has_travel_list')->default(false);
            $table->decimal('requisition_items_total', 16)->default(0);
            $table->decimal('requisition_travel_total', 16)->default(0);
            $table->decimal('total', 16)->default(0);
            $table->longText('notes')->nullable();
            $table->boolean('approved_by_procurement')->default(false);
            $table->boolean('approved_by_accounts')->default(false);
            $table->boolean('approved_by_directors')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisitions');
    }
};

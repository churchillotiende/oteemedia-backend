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
        Schema::create('manual_journals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference_number');
            $table->date('date');
            $table->string('notes')->nullable();
            $table->decimal('total_debit', 16)->default(0);
            $table->decimal('total_credit', 16)->default(0);
            $table->unsignedBigInteger('user_id');
            $table->boolean('is_opening_balance')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_journals');
    }
};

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
        Schema::create('accounts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('number')->nullable();
            $table->string('code')->nullable();
            $table->string('name');
            $table->string('account_type');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('account_type_id');
            $table->unsignedBigInteger('category_id')->default(0);
            $table->decimal('opening_balance', 16)->default(0);
            $table->date('opening_balance_date')->nullable();
            $table->string('system')->nullable();
            $table->boolean('is_manual_journal')->default(false);
            $table->decimal('debit', 10, 4)->default(0);
            $table->decimal('credit', 10, 4)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};

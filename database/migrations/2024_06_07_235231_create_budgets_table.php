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
        Schema::create('budgets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference_number');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('proposal_id')->nullable();
            $table->date('date')->nullable();
            $table->decimal('amount', 16)->default(0);
            $table->longText('notes')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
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
        Schema::dropIfExists('budgets');
    }
};

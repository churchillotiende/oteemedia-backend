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
        Schema::create('discussions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('referenceable_type');
            $table->unsignedBigInteger('referenceable_id');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['referenceable_id', 'referenceable_type']);
            $table->index(['referenceable_type', 'referenceable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discussions');
    }
};

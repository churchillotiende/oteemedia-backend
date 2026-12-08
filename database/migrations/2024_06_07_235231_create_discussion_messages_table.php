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
        Schema::create('discussion_messages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('discussion_id')->index();
            $table->unsignedInteger('user_id');
            $table->string('message', 500);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['discussion_id', 'message']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discussion_messages');
    }
};

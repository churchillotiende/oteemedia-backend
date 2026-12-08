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
        Schema::create('travel_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('destination')->nullable();
            $table->date('departure_date')->nullable();
            $table->date('return_date')->nullable();
            $table->string('return_time')->nullable();
            $table->string('accomodation')->nullable();
            $table->string('flight_number')->nullable();
            $table->string('hotel_name')->nullable();
            $table->string('hotel_address')->nullable();
            $table->string('hotel_contact_person')->nullable();
            $table->string('hotel_phone_number')->nullable();
            $table->string('hotel_email')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->unsignedInteger('country_id')->nullable();
            $table->softDeletes();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_requisitions');
    }
};

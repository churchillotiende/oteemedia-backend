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
        Schema::create('travel', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('email');
            $table->string('staff')->nullable();
            $table->string('programme')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->date('travel_date');
            $table->string('country')->nullable();
            $table->string('hotel_contact')->nullable();
            $table->string('visited_party')->nullable();
            $table->string('hotel_name')->nullable();
            $table->string('hotel_address')->nullable();
            $table->string('approval_date')->nullable();
            $table->string('passport_number')->nullable();
            $table->string('state')->nullable();
            $table->string('phone')->nullable();
            $table->string('visited_party_phone')->nullable();
            $table->string('donor')->nullable();
            $table->string('kin_name')->nullable();
            $table->string('nationality')->nullable();
            $table->string('kin_relationship')->nullable();
            $table->string('kin_contact')->nullable();
            $table->string('allergies')->nullable();
            $table->string('dietary_needs')->nullable();
            $table->string('medical_conditions')->nullable();
            $table->string('blood_group')->nullable();
            $table->longText('travel_purpose')->nullable();
            $table->string('visited_again')->nullable();
            $table->string('speak_local_language')->nullable();
            $table->longText('travel_refusal')->nullable();
            $table->longText('security_awareness')->nullable();
            $table->longText('country_experience')->nullable();
            $table->string('status')->default('Pending');
            $table->string('reference_no')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel');
    }
};

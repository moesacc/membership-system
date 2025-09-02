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
        Schema::create('membership_details', function (Blueprint $table) {
            $table->id();
            $table->string('body_weight');
            $table->string('height');
            $table->string('bmi');
            $table->string('fat');
            $table->string('muscle');
            $table->longText('wcal_measurement');
            $table->string('blood_pressure');
            $table->string('goal');
            $table->string('medical')->nullable();
            $table->foreignId('member_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_details');
    }
};

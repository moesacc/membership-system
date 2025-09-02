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
        Schema::create('daily_workout_progress_trackings', function (Blueprint $table) {
            $table->id();
            $table->string('workout_plan');
            $table->string('exercise_time');
            $table->string('calories_burned');
            $table->string('photo');
            $table->foreignId('member_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_workout_progress_trackings');
    }
};

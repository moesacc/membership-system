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
        Schema::create('membership_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id');
            $table->string('membership_type');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('payment');
            $table->unsignedInteger('trainer_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_infos');
    }
};

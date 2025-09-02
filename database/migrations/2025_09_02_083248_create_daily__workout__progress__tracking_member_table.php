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
        Schema::create('daily__workout__progress__tracking_member', function (Blueprint $table) {
            $table->foreignId('daily__workout__progress__tracking_id');
            $table->foreignId('member_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily__workout__progress__tracking_member');
    }
};

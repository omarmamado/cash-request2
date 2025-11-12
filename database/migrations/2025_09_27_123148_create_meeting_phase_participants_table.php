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
       Schema::create('meeting_phase_participants', function (Blueprint $table) {
    $table->id();
    $table->foreignId('meeting_phase_id')
          ->constrained('meeting_phases')
          ->onDelete('cascade');
    $table->foreignId('user_id')
          ->constrained('users')
          ->onDelete('cascade');
    $table->boolean('attended')->default(false);
    $table->timestamps();

    $table->unique(['meeting_phase_id', 'user_id'], 'unique_meeting_phase_user');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_phase_participants');
    }
};

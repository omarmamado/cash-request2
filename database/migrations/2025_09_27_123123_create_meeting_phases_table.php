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
       Schema::create('meeting_phases', function (Blueprint $table) {
    $table->id();
    $table->foreignId('meeting_id')
          ->constrained('project_meetings')
          ->onDelete('cascade');
    $table->foreignId('phase_id')
          ->constrained('project_inquiry_phases')
          ->onDelete('cascade');
    $table->timestamps();

    $table->unique(['meeting_id', 'phase_id'], 'unique_meeting_phase');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_phases');
    }
};

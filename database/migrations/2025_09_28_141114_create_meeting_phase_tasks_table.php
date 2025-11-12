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
        Schema::create('meeting_phase_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_phase_id')
                ->constrained('meeting_phases')
                ->onDelete('cascade'); 
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('due_date')->nullable();
            $table->foreignId('assigned_to')      
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_phase_tasks');
    }
};

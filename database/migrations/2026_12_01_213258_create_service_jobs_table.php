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
        // Named service_jobs because Laravel already uses a "jobs" table for background tasks
        Schema::create('service_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained();
            // Technician assigned to the job
            $table->foreignId('technician_id')->constrained('users');
            $table->date('scheduled_for');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_jobs');
    }
};

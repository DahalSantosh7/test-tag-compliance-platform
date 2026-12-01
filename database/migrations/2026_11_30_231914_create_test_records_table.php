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
        Schema::create('test_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appliance_id')->constrained();
            $table->foreignId('test_category_id')->constrained();
            // Person who recorded the test
            $table->foreignId('user_id')->constrained();
            // Rule used, kept so the due date can be explained later
            $table->foreignId('interval_rule_id')->constrained();
            $table->date('tested_on');
            $table->string('result');
            $table->decimal('earth_continuity_ohms', 8, 2)->nullable();
            $table->decimal('insulation_resistance_mohms', 8, 2)->nullable();
            $table->unsignedInteger('rcd_trip_time_ms')->nullable();
            $table->text('notes')->nullable();
            // Stored rather than recalculated, so it stays fixed if a rule changes later
            $table->date('next_due_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_records');
    }
};

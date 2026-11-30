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
        Schema::create('appliances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained();
            $table->foreignId('environment_id')->constrained();
            // Number on the physical tag attached to the item
            $table->string('tag_number')->unique();
            $table->string('description');
            $table->string('location')->nullable();
            $table->string('equipment_type');
            $table->string('insulation_class');
            // in_service, out_of_service or removed; items are never deleted so their history is kept
            $table->string('service_status')->default('in_service');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appliances');
    }
};

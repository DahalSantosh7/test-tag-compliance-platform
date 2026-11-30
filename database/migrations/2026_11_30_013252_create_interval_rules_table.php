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
        Schema::create('interval_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_category_id')->constrained();
            $table->foreignId('environment_id')->constrained();
            // Both empty for the standard rule; set when a client or site has an agreed different interval
            $table->foreignId('client_id')->nullable()->constrained();
            $table->foreignId('site_id')->nullable()->constrained();
            $table->unsignedInteger('interval_months');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interval_rules');
    }
};

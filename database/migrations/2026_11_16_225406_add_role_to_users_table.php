<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
       /**
     * Add the role and account status columns to the users table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Each user has exactly one role, which controls what they can access (FR-02).
            // Defaults to 'client', the most restricted role, so a user created
            // without a role never gets more access than intended.
            $table->enum('role', ['administrator', 'technician', 'client'])
                  ->default('client')
                  ->after('email');

            // Inactive accounts are blocked from logging in (UC-01, alternative flow A2).
            // Accounts are deactivated rather than deleted so their history is kept.
            $table->boolean('is_active')
                  ->default(true)
                  ->after('role');
        });
    }

    /**
     * Remove the columns again if this migration is rolled back.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};

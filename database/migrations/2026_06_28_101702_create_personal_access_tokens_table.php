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
        // Duplicate placeholder migration kept to avoid re-creating the table twice.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op: the actual table is created by the earlier migration.
    }
};

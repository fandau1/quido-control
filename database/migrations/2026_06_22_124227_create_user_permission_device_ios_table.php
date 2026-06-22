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
        Schema::create('user_permission_device_ios', function (Blueprint $table) {

            $table->foreignId('user_permission_device_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('device_io_id')
                ->constrained('device_ios')
                ->cascadeOnDelete();

            $table->string('permission');

            $table->timestamps();

            $table->primary(['user_permission_device_id', 'device_io_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_permission_device_ios');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // First, drop the existing foreign key constraint that references cars
        Schema::table('bookings', function (Blueprint $table) {
            // Drop the foreign key constraint that points to cars table
            $table->dropForeign(['vehicle_id']);
        });

        // Add new foreign key constraint to reference vehicles table instead of cars
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('vehicle_id')
                ->references('id')
                ->on('vehicles')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Reverse the changes
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
        });

        // Add back the foreign key constraint to cars table
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('vehicle_id')
                ->references('id')
                ->on('cars')
                ->onDelete('cascade');
        });
    }
};

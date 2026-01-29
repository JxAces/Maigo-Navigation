<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Drop the existing foreign key constraints
            $table->dropForeign(['building_id']);
            $table->dropForeign(['floor_id']);

            // Make the columns nullable
            $table->unsignedBigInteger('building_id')->nullable()->change();
            $table->unsignedBigInteger('floor_id')->nullable()->change();

            // Re‑add the foreign key constraints
            $table->foreign('building_id')
                  ->references('id')->on('buildings')
                  ->onDelete('cascade');

            $table->foreign('floor_id')
                  ->references('id')->on('floors')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Drop our nullable FKs
            $table->dropForeign(['building_id']);
            $table->dropForeign(['floor_id']);

            // Revert columns back to non‑nullable
            $table->unsignedBigInteger('building_id')->nullable(false)->change();
            $table->unsignedBigInteger('floor_id')->nullable(false)->change();

            // Re‑create original FKs
            $table->foreign('building_id')
                  ->references('id')->on('buildings')
                  ->onDelete('cascade');

            $table->foreign('floor_id')
                  ->references('id')->on('floors')
                  ->onDelete('cascade');
        });
    }
};

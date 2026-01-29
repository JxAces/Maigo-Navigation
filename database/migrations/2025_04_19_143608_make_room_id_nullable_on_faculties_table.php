<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('faculties', function (Blueprint $table) {
            // drop existing FK first
            $table->dropForeign(['room_id']);

            // make room_id nullable
            $table->unsignedBigInteger('room_id')->nullable()->change();

            // re-create the foreign key
            $table->foreign('room_id')
                  ->references('id')->on('rooms')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('faculties', function (Blueprint $table) {
            // drop the nullable FK
            $table->dropForeign(['room_id']);

            // revert to non‑nullable
            $table->unsignedBigInteger('room_id')->nullable(false)->change();

            // re-create original FK
            $table->foreign('room_id')
                  ->references('id')->on('rooms')
                  ->onDelete('cascade');
        });
    }
};

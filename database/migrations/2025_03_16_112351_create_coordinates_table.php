<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coordinates', function (Blueprint $table) {
            $table->id();
            $table->decimal('long', 10, 7);
            $table->decimal('lat', 10, 7);
            $table->timestamps();
        });

        // Add Coordinates ID to Buildings Table
        Schema::table('buildings', function (Blueprint $table) {
            $table->foreignId('coordinates_id')->nullable()->constrained('coordinates')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            $table->dropForeign(['coordinates_id']);
            $table->dropColumn('coordinates_id');
        });

        Schema::dropIfExists('coordinates');
    }
};

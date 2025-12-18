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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->text('description');
            $table->text('long_description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('image');
            $table->json('highlights')->nullable();
            $table->decimal('rating', 2, 1)->default(0.0);
            $table->integer('reviews')->default(0);
            $table->string('duration')->nullable();
            $table->string('best_time')->nullable();
            $table->json('images')->nullable();
            $table->json('itinerary')->nullable();
            $table->json('included')->nullable();
            $table->json('not_included')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};

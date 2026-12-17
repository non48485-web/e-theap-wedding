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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->constrained('templates')->restrictOnDelete();
            $table->string('slug')->unique();
            $table->string('title_km');
            $table->string('title_en');
            $table->dateTime('event_date');
            $table->string('groom_name');
            $table->string('bride_name');
            $table->json('parents_json')->nullable();
            $table->json('schedule_json')->nullable();
            $table->string('location_name');
            $table->string('map_url', 1000)->nullable();
            $table->string('music_url', 1000)->nullable();
            $table->string('khqr_image')->nullable();
            $table->json('gallery_json')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

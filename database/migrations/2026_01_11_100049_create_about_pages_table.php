<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();

            // Hero section
            $table->string('hero_title')->default('About Valdian Cake');
            $table->string('hero_subtitle')->nullable();

            // Background / collage
            $table->string('hero_background')->nullable();
            $table->json('hero_images')->nullable(); // untuk collage foto

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};

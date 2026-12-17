<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('initials', 10)->default('NS');
            $table->string('headline', 255);
            $table->string('hero_greeting', 80)->default("Hi, I'm");
            $table->text('hero_intro');
            $table->json('typing_phrases')->nullable();
            $table->string('about_title', 255)->nullable();
            $table->text('about_bio');
            $table->json('about_highlights')->nullable();
            $table->string('location', 120)->nullable();
            $table->string('email', 160)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('availability_status', 160)->nullable();
            $table->boolean('is_available')->default(true);
            $table->string('profile_image')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('cv_filename')->nullable();
            $table->string('years_experience', 20)->default('2+');
            $table->string('projects_completed', 20)->default('10+');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};

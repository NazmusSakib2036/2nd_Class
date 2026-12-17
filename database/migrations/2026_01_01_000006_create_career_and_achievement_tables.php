<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('role_title', 160);
            $table->string('organization', 160);
            $table->string('organization_url', 255)->nullable();
            $table->string('employment_type', 80)->nullable();
            $table->string('location', 120)->nullable();
            $table->string('start_date', 40);
            $table->string('end_date', 40)->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('summary')->nullable();
            $table->json('responsibilities')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('degree', 180);
            $table->string('institution', 180);
            $table->string('location', 120)->nullable();
            $table->string('start_year', 20);
            $table->string('end_year', 20)->nullable();
            $table->boolean('is_current')->default(false);
            $table->string('cgpa', 40)->nullable();
            $table->text('description')->nullable();
            $table->json('coursework')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('category', 80)->index();
            $table->string('issuer_or_org', 160)->nullable();
            $table->string('date_label', 40)->nullable();
            $table->text('description');
            $table->string('credential_url', 255)->nullable();
            $table->string('icon', 60)->default('award');
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('educations');
        Schema::dropIfExists('experiences');
    }
};

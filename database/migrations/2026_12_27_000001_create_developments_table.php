<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('developments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 140);
            $table->string('slug', 160)->unique();
            $table->string('developer', 120)->nullable();
            $table->string('tagline')->nullable();
            $table->string('hero_description', 500)->nullable();
            $table->string('nav_description', 120)->nullable();
            $table->string('card_image', 2048)->nullable();
            $table->string('hero_image', 2048)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('developments');
    }
};

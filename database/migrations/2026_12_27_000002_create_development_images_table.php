<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('development_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('development_id')->constrained()->cascadeOnDelete();
            $table->string('path', 2048);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->index(['development_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('development_images');
    }
};

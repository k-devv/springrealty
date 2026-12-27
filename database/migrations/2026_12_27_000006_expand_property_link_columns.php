<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('brochure_url', 2048)->nullable()->change();
            $table->string('video_url', 2048)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('brochure_url', 255)->nullable()->change();
            $table->string('video_url', 255)->nullable()->change();
        });
    }
};

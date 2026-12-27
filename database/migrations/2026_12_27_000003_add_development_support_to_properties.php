<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->foreignId('development_id')
                ->nullable()
                ->after('id')
                ->constrained('developments')
                ->restrictOnDelete();
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->dropIndex(['slug']);
            $table->unique('slug');
        });

        Schema::table('property_images', function (Blueprint $table) {
            $table->renameColumn('image', 'path');
        });

        Schema::table('property_images', function (Blueprint $table) {
            $table->unsignedInteger('position')->default(0)->after('path');
            $table->string('alt_text')->nullable()->after('position');
        });
    }

    public function down(): void
    {
        Schema::table('property_images', function (Blueprint $table) {
            $table->dropColumn(['position', 'alt_text']);
        });

        Schema::table('property_images', function (Blueprint $table) {
            $table->renameColumn('path', 'image');
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->index('slug');
            $table->dropConstrainedForeignId('development_id');
        });
    }
};

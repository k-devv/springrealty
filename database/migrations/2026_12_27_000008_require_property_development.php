<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('properties')->whereNull('development_id')->exists()) {
            throw new RuntimeException('Cannot require development_id: some properties are not assigned to a development.');
        }

        Schema::table('properties', function (Blueprint $table) {
            $table->foreignId('development_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->foreignId('development_id')->nullable()->change();
        });
    }
};

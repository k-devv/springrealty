<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Curate the homepage's six featured residences to one representative home
     * from six different developments, each with a strong available cover.
     */
    public function up(): void
    {
        $slugs = [
            'porini-point-2-bedroom-apartment',
            'jabali-towers-1-bedroom-apartment',
            'unity-parkside-2-bedroom-standard-balcony',
            'next-amani-2-bedroom-apartment',
            '156-elara-3-bedroom-townhouse',
            'silverhill-3-bedroom-standard-townhouse',
        ];

        if (DB::table('properties')->whereIn('slug', $slugs)->count() !== count($slugs)) {
            return;
        }

        DB::table('properties')->update(['featured' => false]);
        DB::table('properties')->whereIn('slug', $slugs)->update(['featured' => true]);
    }

    public function down(): void
    {
        // Editorial selection is intentionally not auto-reversed.
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The Elara photo CDN URLs originally stored for the premium triplex and
     * the development's signature gallery are no longer publicly reachable.
     * The matching source photos already exist under storage/app/public/156-elara
     * and are adopted by images:normalize immediately after this migration.
     */
    public function up(): void
    {
        $now = now();
        $development = DB::table('developments')->where('slug', '156-elara')->first();

        if ($development) {
            DB::table('developments')->where('id', $development->id)->update([
                'card_image' => '156-elara/page-01.jpg',
                'hero_image' => '156-elara/page-01.jpg',
                'updated_at' => $now,
            ]);

            $gallery = DB::table('development_images')
                ->where('development_id', $development->id)
                ->where('path', 'like', 'https://i.roamcdn.net/%')
                ->orderBy('position')
                ->orderBy('id')
                ->pluck('id');

            foreach ($gallery as $index => $id) {
                $page = ($index % 12) + 1;
                DB::table('development_images')->where('id', $id)->update([
                    'path' => sprintf('156-elara/page-%02d.jpg', $page),
                    'updated_at' => $now,
                ]);
            }
        }

        $property = DB::table('properties')->where('slug', '156-elara-4-bedroom-premium-triplex')->first();

        if ($property) {
            $images = DB::table('property_images')
                ->where('property_id', $property->id)
                ->where('path', 'like', 'https://i.roamcdn.net/%')
                ->orderBy('position')
                ->orderBy('id')
                ->pluck('id');

            foreach ($images as $index => $id) {
                $page = ($index % 12) + 1;
                DB::table('property_images')->where('id', $id)->update([
                    'path' => sprintf('156-elara/page-%02d.jpg', $page),
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Source CDN URLs are dead; the repaired local references are intentional.
    }
};

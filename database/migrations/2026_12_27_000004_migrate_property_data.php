<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $catalog = [
            [
                'name' => 'Jabali Towers',
                'slug' => 'jabali-towers',
                'developer' => 'Rendeavour',
                'tagline' => 'Studios to Penthouses | From KES 6.1M',
                'hero_description' => 'Studios to penthouses on Thika Road, minutes from Tatu City.',
                'nav_description' => 'Luxury Apartments & Penthouses',
                'card_image' => 'https://jabalitowers.com/wp-content/uploads/2025/11/jpeg-optimizer_residenceimg.png',
                'hero_image' => 'https://jabalitowers.com/wp-content/uploads/2025/11/jpeg-optimizer_residenceimg.png',
                'gallery' => [
                    'https://jabalitowers.com/wp-content/uploads/2025/11/jpeg-optimizer_residenceimg.png',
                    'https://jabalitowers.com/wp-content/uploads/2026/03/elevations-scaled.jpg',
                ],
            ],
            [
                'name' => 'Porini Point',
                'slug' => 'porini-point',
                'developer' => 'Rendeavour',
                'tagline' => '1, 2 & 3 Bed | Wildlife Sanctuary Views | From KES 5.99M',
                'hero_description' => 'Safari-inspired apartments overlooking the Tatu City wildlife sanctuary.',
                'nav_description' => 'Safari-Inspired Living',
                'card_image' => 'https://www.tatucity.com/wp-content/uploads/2025/11/251110_FINAL_Aerial1_PORINI-POINT-scaled.jpg',
                'hero_image' => 'https://www.tatucity.com/wp-content/uploads/2025/11/251110_FINAL_Aerial1_PORINI-POINT-scaled.jpg',
                'gallery' => [
                    'https://www.tatucity.com/wp-content/uploads/2025/11/251110_FINAL_Aerial1_PORINI-POINT-scaled.jpg',
                    'https://jabalitowers.com/wp-content/uploads/2025/12/251110_TATU-CreatShot03-PORINI-POINT.jpg',
                ],
            ],
            [
                'name' => 'NEXT Amani',
                'slug' => 'next-amani',
                'developer' => 'NEXT Properties',
                'tagline' => 'Studios to 3 Bed | Global Developer | From KES 6.5M',
                'hero_description' => 'Modern apartments by a global developer, inside Tatu City.',
                'nav_description' => 'Modern Apartments',
                'card_image' => 'https://static.tildacdn.one/tild3630-3833-4363-b161-356537633231/33.png',
                'hero_image' => 'https://static.tildacdn.one/tild3630-3833-4363-b161-356537633231/33.png',
                'gallery' => [
                    'https://static.tildacdn.one/tild3630-3833-4363-b161-356537633231/33.png',
                    'https://static.tildacdn.one/tild3036-3033-4465-b239-356638616531/_2025-11-20_12454037.png',
                ],
            ],
            [
                'name' => '156 Elara',
                'slug' => '156-elara',
                'developer' => 'Mi Vida Homes',
                'tagline' => '3 & 4 Bed Townhouses | Exclusive 156 Homes | From KES 29.9M',
                'hero_description' => 'An exclusive collection of 156 townhouses in Tatu City.',
                'nav_description' => 'Exclusive Townhouses',
                'card_image' => 'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/d7ec6b3eb3b9073932595d86e0fb032e/-eyJvdyI6IkNBUlRJRVIgQ0FSVEVSIFJFQUxUT1JTIn0%3D/prod-property-core-backend-media-brk/9543386/377b65f0-79b0-428e-954e-2defb7bc0e82.jpeg',
                'hero_image' => 'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/d7ec6b3eb3b9073932595d86e0fb032e/-eyJvdyI6IkNBUlRJRVIgQ0FSVEVSIFJFQUxUT1JTIn0%3D/prod-property-core-backend-media-brk/9543386/377b65f0-79b0-428e-954e-2defb7bc0e82.jpeg',
                'gallery' => [
                    'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/d7ec6b3eb3b9073932595d86e0fb032e/-eyJvdyI6IkNBUlRJRVIgQ0FSVEVSIFJFQUxUT1JTIn0%3D/prod-property-core-backend-media-brk/9543386/377b65f0-79b0-428e-954e-2defb7bc0e82.jpeg',
                    'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/ff74fb59a510953c5610f081af041e77/-/prod-property-core-backend-media-brk/9543389/4c345090-e59a-46ac-8f5a-509c68c53dc3.jpeg',
                    'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/51bb650110f0af1a33d8665a2e79de64/-/prod-property-core-backend-media-brk/9543392/fdaa248d-6d28-4e11-b553-188b0f24bc3c.jpeg',
                    'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/0fc67d1a2383b4f5bc43b8f383ac409a/-/prod-property-core-backend-media-brk/9543395/c45a8836-42a9-4905-8af6-38d63b415ce9.jpeg',
                    'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/a359d48d94178d74d5c4169f342f0f3f/-/prod-property-core-backend-media-brk/9543398/0b143b06-0f35-4369-ac7c-1c123793578e.jpeg',
                    'https://i.roamcdn.net/prop/brk/gallery-main-900w-watermark/3dc9df31a530a72579b8ad6670248c36/-/prod-property-core-backend-media-brk/9543401/22eca43e-0127-4b1b-8365-52d8da00857b.jpeg',
                ],
            ],
            [
                'name' => 'Kijani Ridge',
                'slug' => 'kijani-ridge',
                'developer' => 'Rendeavour',
                'tagline' => '1/4 & 1/2 Acre Plots | Dam Views | From KES 24M',
                'hero_description' => 'Serviced plots with dam views for the home you design yourself.',
                'nav_description' => 'Premium Villas',
                'card_image' => 'https://www.tatucity.com/wp-content/uploads/WhatsApp-Image-2024-10-30-at-22.14.11-3-1600x900.jpeg',
                'hero_image' => 'https://www.tatucity.com/wp-content/uploads/WhatsApp-Image-2024-10-30-at-22.14.11-3-1600x900.jpeg',
                'gallery' => [
                    'https://www.tatucity.com/wp-content/uploads/WhatsApp-Image-2024-10-30-at-22.14.11-3-1600x900.jpeg',
                    'https://www.tatucity.com/wp-content/uploads/Kijani-Ridge-R223-Twilight-Shot-1600x900.jpeg',
                ],
            ],
            [
                'name' => 'Silverhill',
                'slug' => 'silverhill',
                'developer' => 'Unity Homes',
                'tagline' => '3 & 4 Bed Townhouses | Georgian Design | From KES 36.9M',
                'hero_description' => 'Georgian-style townhouses by Unity Homes in Tatu City.',
                'nav_description' => 'Georgian Townhouses by Unity Homes',
                'card_image' => 'https://unityhomes.co.ke/wp-content/uploads/2026/01/Silver-Hill-Clubhouse-Aerial-Shot-1024x576.webp',
                'hero_image' => 'https://unityhomes.co.ke/wp-content/uploads/2026/01/Silver-Hill-Clubhouse-Aerial-Shot-1024x576.webp',
                'gallery' => [
                    'https://unityhomes.co.ke/wp-content/uploads/2026/06/Silver-Hill_exterior_neighbourhood-view_web_header.webp',
                    'https://unityhomes.co.ke/wp-content/uploads/2026/01/Silver-Hill-Clubhouse-Aerial-Shot-1024x576.webp',
                    'https://unityhomes.co.ke/wp-content/uploads/2026/06/Silver-Hill_Front-view_i_web_header.webp',
                    'https://unityhomes.co.ke/wp-content/uploads/2026/06/Silver-Hill_Staircase-1024x1024.webp',
                    'https://unityhomes.co.ke/wp-content/uploads/2026/01/Silver-Hill-Aerial-view-render-scaled.webp',
                ],
            ],
            [
                'name' => 'Unity Parkside',
                'slug' => 'unity-parkside',
                'developer' => 'Unity Homes',
                'tagline' => '2 & 3 Bed Apartments | Central Park Living | From KES 10.8M',
                'hero_description' => '2 & 3 bedroom apartments around a central park, next to the wildlife sanctuary in Tatu City.',
                'nav_description' => '2 & 3 Bed Apartments by Unity Homes',
                'card_image' => 'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Central-Park_exterior-view_dusk.webp',
                'hero_image' => 'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Central-Park_exterior-view_dusk.webp',
                'gallery' => [
                    'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Central-Park_exterior-view_dusk.webp',
                    'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Exterior-1-scaled.webp',
                    'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_swimming-pool_exterior-view-scaled.webp',
                    'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_development-view-scaled.webp',
                    'https://unityhomes.co.ke/wp-content/uploads/2025/07/Unity-Parkside_Interior_primary-suite_v2-1-scaled.webp',
                ],
            ],
        ];

        $slugToId = [];

        foreach ($catalog as $position => $row) {
            $gallery = $row['gallery'];
            unset($row['gallery']);

            $id = DB::table('developments')->insertGetId(array_merge($row, [
                'is_active' => true,
                'position' => $position + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]));

            $slugToId[$row['slug']] = $id;

            foreach ($gallery as $imagePosition => $path) {
                DB::table('development_images')->insert([
                    'development_id' => $id,
                    'path' => $path,
                    'position' => $imagePosition + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $nameToId = [];
        foreach ($catalog as $row) {
            $nameToId[$row['name']] = $slugToId[$row['slug']];
        }

        $properties = DB::table('properties')->orderBy('id')->get();

        foreach ($properties as $property) {
            $developmentName = $property->property_type ?: 'Jabali Towers';

            if (! isset($nameToId[$developmentName])) {
                $slug = Str::slug($developmentName) ?: 'development-'.$property->id;
                $existing = DB::table('developments')->where('slug', $slug)->value('id');
                if ($existing) {
                    $nameToId[$developmentName] = $existing;
                } else {
                    $nameToId[$developmentName] = DB::table('developments')->insertGetId([
                        'name' => $developmentName,
                        'slug' => $slug,
                        'developer' => $property->developer,
                        'card_image' => null,
                        'hero_image' => null,
                        'is_active' => true,
                        'position' => (int) DB::table('developments')->max('position') + 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            $features = [];
            if (is_string($property->key_features) && trim($property->key_features) !== '') {
                $decoded = json_decode($property->key_features, true);
                $items = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                    ? $decoded
                    : (preg_split('/[\r\n,|]+/', $property->key_features) ?: []);

                foreach ($items as $item) {
                    if (! is_scalar($item)) {
                        continue;
                    }
                    $item = trim((string) $item);
                    if ($item !== '') {
                        $features[] = $item;
                    }
                }
                $features = array_values(array_unique($features));
            }

            DB::table('properties')->where('id', $property->id)->update([
                'development_id' => $nameToId[$developmentName],
                'unit_type' => $property->unit_type !== null ? strtolower(trim($property->unit_type)) : null,
                'key_features' => $features === []
                    ? null
                    : json_encode($features, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => $now,
            ]);
        }

        $positionByProperty = [];
        $images = DB::table('property_images')->orderBy('id')->get();

        foreach ($images as $image) {
            $path = $image->path;

            // Legacy rows pointed at the old public path while files live under
            // storage/app/public. The images:normalize command adopts them next.
            if (str_starts_with($path, 'https://springreallty.com/156-elara/')) {
                $path = Str::after($path, 'https://springreallty.com/');
            }

            $position = ($positionByProperty[$image->property_id] ?? 0) + 1;
            $positionByProperty[$image->property_id] = $position;

            DB::table('property_images')->where('id', $image->id)->update([
                'path' => $path,
                'position' => $position,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        foreach (DB::table('properties')->whereNotNull('development_id')->orderBy('id')->get() as $property) {
            $development = DB::table('developments')->where('id', $property->development_id)->first();

            if ($development) {
                DB::table('properties')->where('id', $property->id)->update([
                    'property_type' => $development->name,
                    'developer' => $development->developer,
                ]);
            }
        }

        DB::table('development_images')->delete();
        DB::table('developments')->delete();
        DB::table('properties')->update(['development_id' => null]);
    }
};

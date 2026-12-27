<?php

namespace Tests\Feature;

use App\Models\Development;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class CurateGalleryCoversTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_curates_elara_and_unity_covers_and_is_idempotent(): void
    {
        Storage::fake('images');

        $elara = Development::where('slug', '156-elara')->firstOrFail();
        $unity = Development::where('slug', 'unity-parkside')->firstOrFail();
        $asset = (string) file_get_contents(resource_path('images/curated/156-elara-exterior.jpg'));

        $elaraProperty = Property::create([
            'development_id' => $elara->id,
            'title' => 'Elara Curated Test Home',
            'price' => 45000000,
            'status' => 'for_sale',
        ]);
        $elaraOriginal = $elaraProperty->images()->create([
            'path' => 'images/legacy/floorplan.jpg',
            'position' => 1,
        ]);

        $unityProperty = Property::create([
            'development_id' => $unity->id,
            'title' => 'Unity Curated Test Home',
            'price' => 10800000,
            'status' => 'for_sale',
        ]);
        $unityImages = [];
        foreach (['bedroom.jpg', 'living.jpg', 'exterior.webp', 'kitchen.jpg', 'bathroom.jpg'] as $index => $filename) {
            $unityImages[] = $unityProperty->images()->create([
                'path' => 'images/legacy/'.$filename,
                'position' => $index + 1,
            ]);
        }

        $this->artisan('content:curate-covers')->assertExitCode(0);

        $elara->refresh()->load('images');
        $this->assertStringStartsWith('images/developments/'.$elara->id.'-156-elara/card-', $elara->card_image);
        $this->assertStringStartsWith('images/developments/'.$elara->id.'-156-elara/hero-', $elara->hero_image);
        $this->assertSame(
            hash('sha256', $asset),
            hash('sha256', Storage::disk('images')->get(Str::after($elara->card_image, 'images/'))),
        );
        $this->assertStringStartsWith('images/developments/'.$elara->id.'-156-elara/gallery/image-', $elara->images->first()->path);
        Storage::disk('images')->assertExists(Str::after($elara->images->first()->path, 'images/'));

        $elaraProperty->refresh()->load('images');
        $this->assertStringStartsWith(
            'images/properties/'.$elaraProperty->id.'-elara-curated-test-home/gallery/cover-',
            $elaraProperty->images->first()->path,
        );
        $this->assertSame($elaraOriginal->id, $elaraProperty->images[1]->id);
        $this->assertSame(2, $elaraProperty->images[1]->position);
        Storage::disk('images')->assertExists(Str::after($elaraProperty->images->first()->path, 'images/'));

        $unityProperty->refresh()->load('images');
        $this->assertStringEndsWith('.webp', $unityProperty->images->first()->path);
        $this->assertSame($unityImages[2]->id, $unityProperty->images->first()->id);
        $this->assertSame([1, 2, 3, 4, 5], $unityProperty->images->pluck('position')->all());

        $developmentImageCount = DB::table('development_images')->count();
        $propertyImageCount = DB::table('property_images')->count();

        $this->artisan('content:curate-covers')
            ->expectsOutputToContain('Curated changes 0')
            ->assertExitCode(0);

        $this->assertSame($developmentImageCount, DB::table('development_images')->count());
        $this->assertSame($propertyImageCount, DB::table('property_images')->count());
    }
}

<?php

namespace Tests\Feature;

use App\Models\Development;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class LocalizeImagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('images');
    }

    public function test_reachable_external_images_are_downloaded_into_canonical_storage(): void
    {
        Http::fake([
            '*' => Http::response('jpeg-bytes', 200, ['Content-Type' => 'image/jpeg']),
        ]);

        $development = Development::firstOrFail();
        $property = Property::create([
            'development_id' => $development->id,
            'title' => 'Localize Me',
            'price' => 5000000,
            'status' => 'for_sale',
        ]);
        $image = $property->images()->create([
            'path' => 'https://cdn.example.com/property.jpg',
            'position' => 1,
        ]);

        $this->artisan('images:localize')->assertExitCode(0);

        $image->refresh();
        $this->assertStringStartsWith(
            'images/properties/'.$property->id.'-localize-me/gallery/image-',
            $image->path,
        );
        $this->assertStringEndsWith('.jpg', $image->path);
        Storage::disk('images')->assertExists(Str::after($image->path, 'images/'));
    }

    public function test_failed_downloads_leave_the_original_reference_untouched(): void
    {
        Http::fake([
            'https://cdn.example.com/broken.jpg' => Http::response('', 404),
        ]);

        $development = Development::firstOrFail();
        $property = Property::create([
            'development_id' => $development->id,
            'title' => 'Broken External Home',
            'price' => 5000000,
            'status' => 'for_sale',
        ]);
        $image = $property->images()->create([
            'path' => 'https://cdn.example.com/broken.jpg',
            'position' => 1,
        ]);

        $this->artisan('images:localize')->assertExitCode(1);

        $this->assertSame('https://cdn.example.com/broken.jpg', $image->fresh()->path);
    }
}

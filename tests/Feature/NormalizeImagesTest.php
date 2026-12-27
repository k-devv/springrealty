<?php

namespace Tests\Feature;

use App\Models\Development;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class NormalizeImagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('images');
        Storage::fake('public');

        // The Elara repair migration points at these legacy source files.
        foreach (range(1, 12) as $page) {
            Storage::disk('public')->put(sprintf('156-elara/page-%02d.jpg', $page), 'elara-source-image');
        }
    }

    public function test_legacy_local_images_are_adopted_into_the_canonical_layout(): void
    {
        $development = Development::firstOrFail();
        // Shift IDs so the property ID and image ID are intentionally different.
        Property::create([
            'development_id' => $development->id,
            'title' => 'Earlier Dummy Home',
            'price' => 5000000,
            'status' => 'for_sale',
        ]);
        $property = Property::create([
            'development_id' => $development->id,
            'title' => 'Legacy Gallery Home',
            'price' => 5000000,
            'status' => 'for_sale',
        ]);

        Storage::disk('public')->put('legacy/photo.jpg', 'legacy-image-bytes');
        $local = $property->images()->create(['path' => 'legacy/photo.jpg', 'position' => 1]);
        $external = $property->images()->create(['path' => 'https://example.com/photo.jpg', 'position' => 2]);

        $this->artisan('images:normalize')->assertExitCode(0);

        $local->refresh();
        $external->refresh();

        $this->assertStringStartsWith(
            'images/properties/'.$property->id.'-legacy-gallery-home/gallery/image-',
            $local->path,
        );
        $this->assertSame('https://example.com/photo.jpg', $external->path);
        Storage::disk('images')->assertExists(Str::after($local->path, 'images/'));

        // Source copies remain until cleanup is explicitly requested.
        Storage::disk('public')->assertExists('legacy/photo.jpg');
    }

    public function test_cleanup_removes_legacy_sources_only_after_a_successful_import(): void
    {
        $development = Development::firstOrFail();
        $property = Property::create([
            'development_id' => $development->id,
            'title' => 'Cleanup Home',
            'price' => 5000000,
            'status' => 'for_sale',
        ]);

        Storage::disk('public')->put('legacy/cleanup.jpg', 'legacy-image-bytes');
        $local = $property->images()->create(['path' => 'legacy/cleanup.jpg', 'position' => 1]);

        $this->artisan('images:normalize', ['--cleanup-legacy' => true])->assertExitCode(0);

        $local->refresh();
        Storage::disk('images')->assertExists(Str::after($local->path, 'images/'));
        Storage::disk('public')->assertMissing('legacy/cleanup.jpg');
    }

    public function test_audit_reports_success_when_all_local_references_exist(): void
    {
        $this->artisan('images:normalize')->assertExitCode(0);
        $development = Development::firstOrFail();
        $property = Property::create([
            'development_id' => $development->id,
            'title' => 'Audit Home',
            'price' => 5000000,
            'status' => 'for_sale',
        ]);

        Storage::disk('images')->put('properties/'.$property->id.'-audit-home/gallery/image-abc.jpg', 'bytes');
        $property->images()->create([
            'path' => 'images/properties/'.$property->id.'-audit-home/gallery/image-abc.jpg',
            'position' => 1,
        ]);

        $this->artisan('images:audit')
            ->expectsOutputToContain('Missing local files: 0')
            ->assertExitCode(0);
    }
}

<?php

namespace Tests\Feature;

use App\Support\ImageStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class ImageStoreTest extends TestCase
{
    public function test_images_are_stored_under_entity_id_and_slug(): void
    {
        Storage::fake('images');

        $path = app(ImageStore::class)->store(
            UploadedFile::fake()->image('photo.jpg', 1200, 800),
            'properties',
            12,
            'Unity Parkside & Garden',
            'image',
            'gallery',
        );

        $this->assertMatchesRegularExpression(
            '#^images/properties/12-unity-parkside-garden/gallery/image-[a-z0-9]{8}\.jpg$#',
            $path,
        );
        Storage::disk('images')->assertExists(str_replace('images/', '', $path));
    }

    public function test_development_roles_are_enforced(): void
    {
        Storage::fake('images');
        $store = app(ImageStore::class);
        $file = UploadedFile::fake()->image('cover.jpg');

        $this->assertStringStartsWith(
            'images/developments/3-next-amani/card-',
            $store->store($file, 'developments', 3, 'NEXT Amani', 'card'),
        );

        $this->expectException(InvalidArgumentException::class);
        $store->store($file, 'developments', 3, 'NEXT Amani', 'not-a-role');
    }

    public function test_unknown_entities_are_rejected(): void
    {
        Storage::fake('images');

        $this->expectException(InvalidArgumentException::class);
        app(ImageStore::class)->store(
            UploadedFile::fake()->image('x.jpg'),
            'secrets',
            1,
            'nope',
            'image',
        );
    }

    public function test_delete_refuses_paths_outside_the_images_disk(): void
    {
        Storage::fake('images');
        $store = app(ImageStore::class);

        $this->assertFalse($store->delete('images/../../.env'));
        $this->assertFalse($store->delete('https://example.com/photo.jpg'));
        $this->assertNull($store->diskPath('images/../.env'));
        $this->assertNull($store->diskPath('/var/www/html/config.php'));
    }

    public function test_urls_handle_canonical_local_paths_and_legacy_external_urls(): void
    {
        $store = app(ImageStore::class);

        $this->assertSame('https://example.com/photo.jpg', $store->url('https://example.com/photo.jpg'));
        $this->assertStringEndsWith('/images/properties/1-a/gallery/image-abc.jpg', $store->url('images/properties/1-a/gallery/image-abc.jpg'));
        $this->assertNull($store->url(null));
    }
}

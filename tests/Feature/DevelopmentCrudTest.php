<?php

namespace Tests\Feature;

use App\Models\Development;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DevelopmentCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('images');
        $this->admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($this->admin);
    }

    public function test_the_seven_existing_developments_are_backfilled_in_order_with_their_galleries(): void
    {
        $developments = Development::query()->active()->get();

        $this->assertSame([
            'Jabali Towers',
            'Porini Point',
            'NEXT Amani',
            '156 Elara',
            'Kijani Ridge',
            'Silverhill',
            'Unity Parkside',
        ], $developments->pluck('name')->all());

        $this->assertSame([2, 2, 2, 6, 2, 5, 5], $developments->map(fn (Development $development) => $development->images()->count())->all());
        $this->assertSame('Rendeavour', $developments->firstWhere('name', 'Jabali Towers')->developer);
        $this->assertSame('Unity Homes', $developments->firstWhere('name', 'Unity Parkside')->developer);
    }

    public function test_development_list_paginates_at_fifteen_with_polished_links(): void
    {
        for ($i = 1; $i <= 9; $i++) {
            Development::create([
                'name' => 'Extra Development '.$i,
                'slug' => 'extra-development-'.$i,
                'is_active' => true,
                'position' => 7 + $i,
            ]);
        }

        $response = $this->get(route('admin.developments.index'));
        $response->assertOk()
            ->assertSee('Showing 1–15 of 16')
            ->assertSee('aria-label="Go to page 2"', false);
        $this->assertCount(15, $response->viewData('developments')->items());
    }

    public function test_a_development_can_be_created_with_signature_and_gallery_images(): void
    {
        $response = $this->post(route('admin.developments.store'), [
            'name' => 'Riverside Gardens',
            'developer' => 'Green Estates',
            'tagline' => '2 & 3 Bed Garden Homes | From KES 12M',
            'hero_description' => 'Quiet garden homes beside the river.',
            'nav_description' => 'Garden Homes',
            'position' => 20,
            'is_active' => '1',
            'card_file' => UploadedFile::fake()->image('card.jpg', 1600, 1000),
            'hero_file' => UploadedFile::fake()->image('hero.jpg', 1600, 900),
            'gallery_files' => [
                UploadedFile::fake()->image('one.jpg', 1200, 800),
                UploadedFile::fake()->image('two.jpg', 1200, 800),
            ],
        ]);

        $development = Development::where('slug', 'riverside-gardens')->firstOrFail();
        $response->assertRedirect(route('admin.developments.edit', $development));

        $this->assertSame('Green Estates', $development->developer);
        $this->assertTrue($development->is_active);
        $this->assertSame(20, $development->position);
        $this->assertStringStartsWith('images/developments/'.$development->id.'-riverside-gardens/card-', $development->card_image);
        $this->assertStringStartsWith('images/developments/'.$development->id.'-riverside-gardens/hero-', $development->hero_image);
        $this->assertCount(2, $development->images);

        Storage::disk('images')->assertExists(Str::after($development->card_image, 'images/'));
        Storage::disk('images')->assertExists(Str::after($development->hero_image, 'images/'));
        Storage::disk('images')->assertExists(Str::after($development->images->first()->path, 'images/'));
    }

    public function test_updating_a_development_replaces_hero_and_syncs_the_gallery(): void
    {
        $this->post(route('admin.developments.store'), [
            'name' => 'Update Gardens',
            'developer' => 'Green Estates',
            'is_active' => '1',
            'card_file' => UploadedFile::fake()->image('card.jpg'),
            'hero_file' => UploadedFile::fake()->image('hero.jpg'),
            'gallery_files' => [
                UploadedFile::fake()->image('one.jpg'),
                UploadedFile::fake()->image('two.jpg'),
            ],
        ])->assertSessionHasNoErrors();

        $development = Development::where('slug', 'update-gardens')->firstOrFail();
        $oldCard = $development->card_image;
        $oldHero = $development->hero_image;
        [$firstGallery, $secondGallery] = $development->images->all();

        $this->put(route('admin.developments.update', $development), [
            'name' => 'Update Gardens Renamed',
            'developer' => 'Green Estates',
            'tagline' => 'A new tagline',
            'hero_description' => 'A new hero sentence.',
            'nav_description' => 'Garden Homes',
            'position' => 12,
            'is_active' => '0',
            'hero_file' => UploadedFile::fake()->image('new-hero.jpg'),
            'remove_images' => [$firstGallery->id],
            'gallery_files' => [UploadedFile::fake()->image('three.jpg')],
        ])->assertRedirect(route('admin.developments.edit', $development));

        $development->refresh()->load('images');

        $this->assertSame('Update Gardens Renamed', $development->name);
        $this->assertSame('update-gardens', $development->slug);
        $this->assertFalse($development->is_active);
        $this->assertSame(12, $development->position);
        $this->assertSame($oldCard, $development->card_image);
        $this->assertNotSame($oldHero, $development->hero_image);

        $this->assertCount(2, $development->images);
        $this->assertSame($secondGallery->id, $development->images[0]->id);
        $this->assertNotSame($secondGallery->id, $development->images[1]->id);

        Storage::disk('images')->assertExists(Str::after($oldCard, 'images/'));
        Storage::disk('images')->assertMissing(Str::after($oldHero, 'images/'));
        Storage::disk('images')->assertMissing(Str::after($firstGallery->path, 'images/'));
        Storage::disk('images')->assertExists(Str::after($secondGallery->path, 'images/'));
        Storage::disk('images')->assertExists(Str::after($development->hero_image, 'images/'));
        Storage::disk('images')->assertExists(Str::after($development->images[1]->path, 'images/'));
    }

    public function test_a_development_with_properties_cannot_be_deleted(): void
    {
        $development = Development::where('slug', 'jabali-towers')->firstOrFail();

        Property::create([
            'development_id' => $development->id,
            'title' => 'Occupied Unit',
            'price' => 5000000,
            'status' => 'for_sale',
        ]);

        $this->from(route('admin.developments.edit', $development))
            ->delete(route('admin.developments.destroy', $development))
            ->assertRedirect(route('admin.developments.edit', $development))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('developments', ['id' => $development->id]);
    }

    public function test_an_empty_development_can_be_deleted_and_its_images_are_removed(): void
    {
        $this->post(route('admin.developments.store'), [
            'name' => 'Temporary Place',
            'is_active' => '1',
            'card_file' => UploadedFile::fake()->image('card.jpg'),
            'gallery_files' => [UploadedFile::fake()->image('one.jpg')],
        ])->assertSessionHasNoErrors();

        $development = Development::where('slug', 'temporary-place')->firstOrFail();
        $paths = [$development->card_image, $development->images->first()->path];

        $this->delete(route('admin.developments.destroy', $development))
            ->assertRedirect(route('admin.developments.index'));

        $this->assertDatabaseMissing('developments', ['id' => $development->id]);
        $this->assertDatabaseMissing('development_images', ['development_id' => $development->id]);

        foreach ($paths as $path) {
            Storage::disk('images')->assertMissing(Str::after($path, 'images/'));
        }
    }
}

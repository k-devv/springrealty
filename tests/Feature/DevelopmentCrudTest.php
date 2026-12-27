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

    public function test_development_workspace_lists_only_properties_inside_the_selected_development(): void
    {
        $jabali = Development::where('slug', 'jabali-towers')->firstOrFail();
        $next = Development::where('slug', 'next-amani')->firstOrFail();

        $this->makeProperty($jabali, 'Jabali Workspace Unit');
        $this->makeProperty($next, 'Next Amani Workspace Unit');

        $default = $this->get(route('admin.developments.index'));
        $default->assertOk()
            ->assertSee('Browse by development')
            ->assertSee('Jabali Workspace Unit')
            ->assertDontSee('Next Amani Workspace Unit')
            ->assertSee('Edit development')
            ->assertDontSee('New Property')
            ->assertDontSee(route('admin.properties.create'), false);

        $selected = $this->get(route('admin.developments.index', ['development' => $next->id]));
        $selected->assertOk()
            ->assertSee('Next Amani Workspace Unit')
            ->assertDontSee('Jabali Workspace Unit')
            ->assertDontSee(route('admin.properties.create'), false)
            ->assertViewHas('activeDevelopment', fn (Development $development) => $development->id === $next->id);
    }

    public function test_properties_inside_a_selected_development_paginate_at_fifteen(): void
    {
        $development = Development::where('slug', 'next-amani')->firstOrFail();

        for ($i = 1; $i <= 16; $i++) {
            $this->makeProperty($development, 'Inside Development '.$i);
        }

        $pageOne = $this->get(route('admin.developments.index', ['development' => $development->id]));
        $pageOne->assertOk()
            ->assertSee('Showing 1–15 of 16')
            ->assertSee('aria-label="Go to page 2"', false);
        $this->assertCount(15, $pageOne->viewData('properties')->items());

        $pageTwo = $this->get(route('admin.developments.index', ['development' => $development->id, 'page' => 2]));
        $pageTwo->assertOk()->assertSee('Showing 16–16 of 16');
        $this->assertCount(1, $pageTwo->viewData('properties')->items());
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

    public function test_development_can_be_created_with_only_its_name(): void
    {
        $response = $this->post(route('admin.developments.store'), [
            'name' => 'Minimal Heights',
        ]);

        $development = Development::where('slug', 'minimal-heights')->firstOrFail();
        $response->assertRedirect(route('admin.developments.edit', $development));

        $this->assertSame('Minimal Heights', $development->name);
        $this->assertSame('minimal-heights', $development->slug);
        $this->assertSame(8, $development->position);
        $this->assertFalse($development->is_active);
        $this->assertNull($development->developer);
        $this->assertNull($development->tagline);
        $this->assertNull($development->hero_description);
        $this->assertNull($development->nav_description);
        $this->assertNull($development->card_image);
        $this->assertNull($development->hero_image);
        $this->assertSame(0, $development->images()->count());
    }

    public function test_development_update_can_clear_optional_fields_and_remove_all_images(): void
    {
        $this->post(route('admin.developments.store'), [
            'name' => 'Clearable Heights',
            'developer' => 'Clear Developer',
            'tagline' => 'Clear tagline',
            'hero_description' => 'Clear hero description',
            'nav_description' => 'Clear menu',
            'position' => 20,
            'is_active' => '1',
            'card_file' => UploadedFile::fake()->image('card.jpg'),
            'hero_file' => UploadedFile::fake()->image('hero.jpg'),
            'gallery_files' => [UploadedFile::fake()->image('gallery.jpg')],
        ])->assertSessionHasNoErrors();

        $development = Development::where('slug', 'clearable-heights')->firstOrFail()->load('images');
        $oldCard = $development->card_image;
        $oldHero = $development->hero_image;
        $gallery = $development->images->firstOrFail();

        $response = $this->put(route('admin.developments.update', $development), [
            'name' => 'Clearable Heights Renamed',
            'developer' => '',
            'tagline' => '',
            'hero_description' => '',
            'nav_description' => '',
            'position' => '',
            'is_active' => '1',
            'remove_card' => '1',
            'remove_hero' => '1',
            'remove_images' => [$gallery->id],
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.developments.edit', $development));

        $development->refresh()->load('images');

        $this->assertSame('Clearable Heights Renamed', $development->name);
        $this->assertSame('clearable-heights', $development->slug);
        $this->assertSame(20, $development->position);
        $this->assertTrue($development->is_active);
        $this->assertNull($development->developer);
        $this->assertNull($development->tagline);
        $this->assertNull($development->hero_description);
        $this->assertNull($development->nav_description);
        $this->assertNull($development->card_image);
        $this->assertNull($development->hero_image);
        $this->assertSame(0, $development->images()->count());

        foreach ([$oldCard, $oldHero, $gallery->path] as $path) {
            Storage::disk('images')->assertMissing(Str::after($path, 'images/'));
        }
    }

    public function test_development_required_and_typed_fields_are_rejected_when_invalid(): void
    {
        $this->from(route('admin.developments.create'))
            ->post(route('admin.developments.store'), [
                'name' => '',
                'position' => 0,
                'is_active' => 'maybe',
            ])
            ->assertRedirect(route('admin.developments.create'))
            ->assertSessionHasErrors(['name', 'position', 'is_active']);

        $this->assertSame(7, Development::count());
    }

    public function test_development_image_fields_are_optional_but_reject_non_images(): void
    {
        $response = $this->from(route('admin.developments.create'))
            ->post(route('admin.developments.store'), [
                'name' => 'Bad Image Heights',
                'card_file' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            ]);

        $response->assertRedirect(route('admin.developments.create'))
            ->assertSessionHasErrors('card_file');
        $this->assertDatabaseMissing('developments', ['name' => 'Bad Image Heights']);
    }

    private function makeProperty(Development $development, string $title): Property
    {
        return Property::create([
            'development_id' => $development->id,
            'title' => $title,
            'description' => 'A sample property inside '.$development->name.'.',
            'price' => 6100000,
            'status' => 'for_sale',
            'unit_type' => 'studio',
            'bedrooms' => 1,
            'bathrooms' => 1,
            'size_sqm' => 72,
        ]);
    }
}

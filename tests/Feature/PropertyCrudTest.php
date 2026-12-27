<?php

namespace Tests\Feature;

use App\Models\Development;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PropertyCrudTest extends TestCase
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

    public function test_the_property_list_paginates_with_twelve_per_page(): void
    {
        $development = Development::firstOrFail();

        for ($i = 1; $i <= 13; $i++) {
            $this->makeProperty($development, ['title' => 'Listed Home '.$i]);
        }

        $pageOne = $this->get(route('admin.properties.index'));
        $pageOne->assertOk()
            ->assertSee('Showing 1–12 of 13')
            ->assertSee('aria-label="Go to page 2"', false);
        $this->assertCount(12, $pageOne->viewData('properties')->items());

        $pageTwo = $this->get(route('admin.properties.index', ['page' => 2]));
        $pageTwo->assertOk()->assertSee('Showing 13–13 of 13');
        $this->assertCount(1, $pageTwo->viewData('properties')->items());
    }

    public function test_property_logs_tab_paginates_fifteen_newest_first_with_nairobi_time(): void
    {
        $development = Development::firstOrFail();

        for ($i = 1; $i <= 16; $i++) {
            $property = $this->makeProperty($development, ['title' => 'Log Home '.$i]);
            $property->forceFill([
                'updated_at' => Carbon::parse('2026-12-27 13:00:00', 'UTC')->subMinutes(16 - $i),
            ])->saveQuietly();
        }

        $response = $this->get(route('admin.properties.index', ['view' => 'log']));

        $response->assertOk()
            ->assertSee('Property logs')
            ->assertSee('Times shown in Nairobi time')
            ->assertSee('Showing 1–15 of 16')
            ->assertSee('27 Dec 2026')
            ->assertSee('16:00')
            ->assertViewHas('properties', fn ($properties) => $properties->first()->title === 'Log Home 16');
    }

    public function test_property_filters_apply_without_an_apply_button(): void
    {
        $response = $this->get(route('admin.properties.index'));

        $response->assertOk()
            ->assertSee('data-auto-filter', false)
            ->assertSee('data-auto-search', false)
            ->assertDontSee('Apply filters');
    }

    public function test_a_property_can_be_created_with_clean_features_and_images(): void
    {
        $development = Development::where('slug', 'jabali-towers')->firstOrFail();

        $response = $this->post(route('admin.properties.store'), $this->payload($development, [
            'key_features' => "Pool, Gym\nGarden | Parking",
            'images' => [
                UploadedFile::fake()->image('one.jpg', 1200, 800),
                UploadedFile::fake()->image('two.jpg', 1200, 800),
            ],
        ]));

        $property = Property::firstOrFail();
        $response->assertRedirect(route('admin.properties.edit', $property));

        $this->assertSame($development->id, $property->development_id);
        $this->assertSame(['Pool', 'Gym', 'Garden', 'Parking'], $property->key_features);
        $this->assertSame('jabali-towers-studio-apartment', $property->slug);
        $this->assertSame(2, $property->images()->count());

        foreach ($property->images as $image) {
            $this->assertStringStartsWith(
                'images/properties/'.$property->id.'-'.$property->slug.'/gallery/image-',
                $image->path,
            );
            Storage::disk('images')->assertExists(Str::after($image->path, 'images/'));
        }
    }

    public function test_edit_page_renders_for_both_legacy_pipe_strings_and_json_features(): void
    {
        $development = Development::firstOrFail();

        $legacy = $this->makeProperty($development, ['title' => 'Legacy Features Home']);
        DB::table('properties')->where('id', $legacy->id)->update(['key_features' => 'One|Two|Three']);

        $modern = $this->makeProperty($development, [
            'title' => 'Modern Features Home',
            'key_features' => ['Alpha', 'Beta'],
        ]);

        $this->get(route('admin.properties.edit', $legacy))
            ->assertOk()
            ->assertSee('One, Two, Three');

        $this->get(route('admin.properties.edit', $modern))
            ->assertOk()
            ->assertSee('Alpha, Beta');
    }

    public function test_updating_a_property_reorders_removes_and_adds_images(): void
    {
        $development = Development::where('slug', 'jabali-towers')->firstOrFail();
        $otherDevelopment = Development::where('slug', 'next-amani')->firstOrFail();

        $this->post(route('admin.properties.store'), $this->payload($development, [
            'images' => [
                UploadedFile::fake()->image('first.jpg', 1200, 800),
                UploadedFile::fake()->image('second.jpg', 1200, 800),
            ],
        ]))->assertSessionHasNoErrors();

        $property = Property::firstOrFail();
        [$first, $second] = $property->images()->get()->all();

        $response = $this->put(route('admin.properties.update', $property), $this->payload($otherDevelopment, [
            'title' => 'Updated Jabali Home',
            'unit_type' => '2-bedroom',
            'key_features' => 'Breakfast bar, Private terrace',
            'remove_images' => [$first->id],
            'image_order' => [$second->id => 1],
            'images' => [UploadedFile::fake()->image('third.jpg', 1200, 800)],
        ]));

        $response->assertRedirect(route('admin.properties.edit', $property));
        $property->refresh();

        $this->assertSame('Updated Jabali Home', $property->title);
        $this->assertSame($otherDevelopment->id, $property->development_id);
        $this->assertSame('2-bedroom', $property->unit_type);
        $this->assertSame(['Breakfast bar', 'Private terrace'], $property->key_features);

        $remaining = $property->images()->get();
        $this->assertCount(2, $remaining);
        $this->assertSame($second->id, $remaining[0]->id);
        $this->assertSame(1, $remaining[0]->position);
        $this->assertSame(2, $remaining[1]->position);
        $this->assertNotSame($second->id, $remaining[1]->id);

        Storage::disk('images')->assertMissing(Str::after($first->path, 'images/'));
        Storage::disk('images')->assertExists(Str::after($second->path, 'images/'));
        Storage::disk('images')->assertExists(Str::after($remaining[1]->path, 'images/'));
    }

    public function test_deleting_a_property_removes_rows_and_only_local_image_files(): void
    {
        $development = Development::firstOrFail();
        $property = $this->makeProperty($development, ['title' => 'Delete Me']);

        $localPath = 'images/properties/'.$property->id.'-'.$property->slug.'/gallery/image-test.jpg';
        $relative = Str::after($localPath, 'images/');
        Storage::disk('images')->put($relative, 'fake-image-bytes');
        $property->images()->create(['path' => $localPath, 'position' => 1]);
        $property->images()->create(['path' => 'https://example.com/remote.jpg', 'position' => 2]);

        $this->delete(route('admin.properties.destroy', $property))
            ->assertRedirect(route('admin.properties.index'));

        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
        $this->assertDatabaseCount('property_images', 0);
        Storage::disk('images')->assertMissing($relative);
    }

    public function test_invalid_unit_types_are_rejected_without_creating_a_listing(): void
    {
        $development = Development::firstOrFail();

        $this->from(route('admin.properties.create'))
            ->post(route('admin.properties.store'), $this->payload($development, ['unit_type' => '4-Bedroom']))
            ->assertRedirect(route('admin.properties.create'))
            ->assertSessionHasErrors('unit_type');

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_property_can_be_created_with_only_its_required_fields(): void
    {
        $development = Development::firstOrFail();

        $response = $this->post(route('admin.properties.store'), [
            'development_id' => $development->id,
            'title' => 'Bare Minimum Home',
            'price' => 4500000,
            'status' => 'for_rent',
        ]);

        $property = Property::firstOrFail();
        $response->assertRedirect(route('admin.properties.edit', $property));

        $this->assertSame($development->id, $property->development_id);
        $this->assertSame('Bare Minimum Home', $property->title);
        $this->assertSame('for_rent', $property->status);
        $this->assertSame('4500000.00', $property->price);

        foreach ([
            'description', 'address', 'city', 'unit_type', 'bedrooms', 'bathrooms',
            'square_feet', 'size_sqm', 'completion_date', 'payment_plan',
            'brochure_url', 'video_url', 'year_built',
        ] as $field) {
            $this->assertNull($property->{$field}, $field.' should be nullable');
        }

        $this->assertNull($property->getRawOriginal('key_features'));
        $this->assertSame([], $property->key_features);
        $this->assertFalse($property->featured);
        $this->assertFalse($property->is_featured_development);
        $this->assertSame(0, $property->images()->count());
    }

    public function test_property_update_can_clear_every_optional_field_and_uncheck_flags(): void
    {
        $development = Development::firstOrFail();

        $this->post(route('admin.properties.store'), $this->payload($development))
            ->assertSessionHasNoErrors();

        $property = Property::firstOrFail();
        $originalSlug = $property->slug;

        $response = $this->put(route('admin.properties.update', $property), [
            'development_id' => $development->id,
            'title' => 'Cleared Optional Home',
            'price' => 6200000,
            'status' => 'for_sale',
            'description' => '',
            'address' => '',
            'city' => '',
            'unit_type' => '',
            'bedrooms' => '',
            'bathrooms' => '',
            'square_feet' => '',
            'size_sqm' => '',
            'completion_date' => '',
            'payment_plan' => '',
            'brochure_url' => '',
            'video_url' => '',
            'key_features' => '',
            'year_built' => '',
            'featured' => '0',
            'is_featured_development' => '0',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.properties.edit', $property));

        $property->refresh();

        $this->assertSame('Cleared Optional Home', $property->title);
        $this->assertSame($originalSlug, $property->slug);
        $this->assertSame('6200000.00', $property->price);

        foreach ([
            'description', 'address', 'city', 'unit_type', 'bedrooms', 'bathrooms',
            'square_feet', 'size_sqm', 'completion_date', 'payment_plan',
            'brochure_url', 'video_url', 'year_built',
        ] as $field) {
            $this->assertNull($property->{$field}, $field.' should clear to null');
        }

        $this->assertNull($property->getRawOriginal('key_features'));
        $this->assertSame([], $property->key_features);
        $this->assertFalse($property->featured);
        $this->assertFalse($property->is_featured_development);
    }

    public function test_property_required_fields_and_invalid_values_are_rejected(): void
    {
        $development = Development::firstOrFail();
        $base = $this->payload($development);

        foreach (['development_id', 'title', 'price', 'status'] as $field) {
            $payload = $base;
            unset($payload[$field]);

            $this->from(route('admin.properties.create'))
                ->post(route('admin.properties.store'), $payload)
                ->assertRedirect(route('admin.properties.create'))
                ->assertSessionHasErrors($field);
        }

        foreach ([
            ['development_id' => 999999],
            ['price' => -1],
            ['status' => 'pending'],
            ['year_built' => (int) date('Y') + 5],
            ['bathrooms' => 'not-a-number'],
        ] as $override) {
            $this->from(route('admin.properties.create'))
                ->post(route('admin.properties.store'), array_merge($base, $override))
                ->assertRedirect(route('admin.properties.create'))
                ->assertSessionHasErrors(array_key_first($override));
        }

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_property_image_field_is_optional_but_rejects_non_images(): void
    {
        $development = Development::firstOrFail();

        $this->from(route('admin.properties.create'))
            ->post(route('admin.properties.store'), $this->payload($development, [
                'images' => [UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf')],
            ]))
            ->assertRedirect(route('admin.properties.create'))
            ->assertSessionHasErrors('images.0');

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_updating_without_choosing_new_images_keeps_current_gallery(): void
    {
        $development = Development::firstOrFail();

        $this->post(route('admin.properties.store'), $this->payload($development, [
            'images' => [UploadedFile::fake()->image('keep.jpg', 1200, 800)],
        ]))->assertSessionHasNoErrors();

        $property = Property::firstOrFail();
        $image = $property->images()->firstOrFail();

        $this->put(route('admin.properties.update', $property), $this->payload($development, [
            'title' => 'Gallery Preserved Home',
        ]))->assertSessionHasNoErrors();

        $this->assertSame(1, $property->images()->count());
        $this->assertSame($image->id, $property->images()->first()->id);
        Storage::disk('images')->assertExists(Str::after($image->path, 'images/'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(Development $development, array $overrides = []): array
    {
        return array_merge([
            'development_id' => $development->id,
            'title' => 'Jabali Towers — Studio Apartment',
            'description' => 'A calm apartment with generous light.',
            'price' => 6100000,
            'address' => 'Tatu City Central, Kiambu County',
            'city' => 'Tatu City',
            'unit_type' => 'studio',
            'status' => 'for_sale',
            'bedrooms' => 0,
            'bathrooms' => 1,
            'square_feet' => 796,
            'size_sqm' => 74,
            'completion_date' => 'Q4 2028',
            'payment_plan' => '10% deposit, balance over 36 months.',
            'brochure_url' => 'https://example.com/brochure.pdf',
            'video_url' => 'https://example.com/tour.mp4',
            'key_features' => 'Open layout, Balcony',
            'year_built' => 2026,
            'featured' => '1',
            'is_featured_development' => '0',
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeProperty(Development $development, array $overrides = []): Property
    {
        return Property::create(array_merge([
            'development_id' => $development->id,
            'title' => 'Sample Property',
            'description' => 'A sample listing.',
            'price' => 5000000,
            'status' => 'for_sale',
            'unit_type' => 'studio',
            'city' => 'Tatu City',
        ], $overrides));
    }
}

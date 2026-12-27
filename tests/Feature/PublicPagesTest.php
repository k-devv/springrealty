<?php

namespace Tests\Feature;

use App\Models\Development;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_data_driven_development_cards_and_featured_properties(): void
    {
        $development = Development::where('slug', 'unity-parkside')->firstOrFail();
        $property = Property::create([
            'development_id' => $development->id,
            'title' => 'Unity Parkside — Featured Home',
            'description' => 'A real listing.',
            'price' => 10800000,
            'status' => 'for_sale',
            'unit_type' => 'apartment',
            'city' => 'Tatu City',
            'featured' => true,
            'key_features' => ['Central park access', 'Swimming pool'],
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Browse by Development')
            ->assertSee('Unity Parkside')
            ->assertSee('2 &amp; 3 Bed Apartments | Central Park Living | From KES 10.8M', false)
            ->assertSee($property->title);
    }

    public function test_property_filters_by_development_using_both_current_and_legacy_query_names(): void
    {
        $jabali = Development::where('slug', 'jabali-towers')->firstOrFail();
        $next = Development::where('slug', 'next-amani')->firstOrFail();

        $jabaliProperty = $this->property($jabali, 'Jabali Filter Home');
        $nextProperty = $this->property($next, 'Next Amani Filter Home');

        foreach (['/properties?development=Jabali+Towers', '/properties?type=Jabali+Towers'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee($jabaliProperty->title)
                ->assertDontSee($nextProperty->title);
        }

        $this->get('/properties?development=Unknown+Place')
            ->assertOk()
            ->assertSee('No properties found matching your criteria.');
    }

    public function test_property_detail_renders_by_id_and_slug_with_clean_features(): void
    {
        $development = Development::where('slug', 'jabali-towers')->firstOrFail();
        $property = Property::create([
            'development_id' => $development->id,
            'title' => 'Jabali Detail Home',
            'description' => 'A detailed listing.',
            'price' => 6100000,
            'status' => 'for_sale',
            'unit_type' => 'studio',
            'address' => 'Tatu City Central',
            'city' => 'Tatu City',
            'key_features' => ['Open layout', 'Private balcony'],
        ]);
        $this->property($development, 'Jabali Related Home');

        $this->get('/properties/'.$property->id)
            ->assertStatus(301)
            ->assertRedirect('/properties/'.$property->slug);

        $this->get('/properties/'.$property->slug)
            ->assertOk()
            ->assertSee($property->title)
            ->assertSee('Rendeavour')
            ->assertSee('Open layout')
            ->assertSee('Private balcony')
            ->assertSee('More from Jabali Towers');

        $this->get('/properties')
            ->assertOk()
            ->assertSee('href="'.route('properties.show', $property->slug).'"', false);
    }

    public function test_sitemap_and_static_pages_work(): void
    {
        $development = Development::firstOrFail();
        $property = $this->property($development, 'Sitemap Home');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('/properties/'.$property->slug, false);

        $this->get('/about')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/login')->assertOk()->assertSee('Continue with Google');
    }

    private function property(Development $development, string $title): Property
    {
        return Property::create([
            'development_id' => $development->id,
            'title' => $title,
            'price' => 5000000,
            'status' => 'for_sale',
            'unit_type' => 'studio',
            'city' => 'Tatu City',
        ]);
    }
}

<?php

namespace Tests\Unit;

use App\Models\Property;
use PHPUnit\Framework\TestCase;

class PropertyFeaturesTest extends TestCase
{
    public function test_legacy_pipe_separated_features_are_read_as_a_clean_array(): void
    {
        $property = new Property;
        $property->setRawAttributes(['key_features' => 'Pool | Gym| 24/7 security ']);

        $this->assertSame(['Pool', 'Gym', '24/7 security'], $property->key_features);
    }

    public function test_json_features_are_read_and_deduplicated(): void
    {
        $property = new Property;
        $property->setRawAttributes(['key_features' => '["Pool","Gym","Pool"]']);

        $this->assertSame(['Pool', 'Gym'], $property->key_features);
    }

    public function test_admin_text_is_normalized_into_canonical_json(): void
    {
        $property = new Property;
        $property->key_features = "Pool, Gym\nGarden | Parking";

        $this->assertSame(['Pool', 'Gym', 'Garden', 'Parking'], $property->key_features);
        $this->assertSame(
            '["Pool","Gym","Garden","Parking"]',
            $property->getAttributes()['key_features'],
        );
    }

    public function test_blank_features_become_null_and_read_as_an_empty_array(): void
    {
        $property = new Property;
        $property->key_features = ' , | ';

        $this->assertNull($property->getAttributes()['key_features']);
        $this->assertSame([], $property->key_features);
    }
}

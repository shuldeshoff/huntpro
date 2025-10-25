<?php

namespace Tests\Feature;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_list_of_active_guides(): void
    {
        // Arrange: Create guides
        Guide::factory()->create([
            'name' => 'John Doe',
            'experience_years' => 5,
            'is_active' => true,
        ]);

        Guide::factory()->create([
            'name' => 'Jane Smith',
            'experience_years' => 10,
            'is_active' => true,
        ]);

        // Create an inactive guide (should not be in response)
        Guide::factory()->create([
            'name' => 'Bob Wilson',
            'is_active' => false,
        ]);

        // Act: Make API request
        $response = $this->getJson('/api/v1/guides');

        // Assert: Check response
        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'experience_years', 'is_active', 'created_at']
                ]
            ]);
    }

    public function test_can_filter_guides_by_minimum_experience(): void
    {
        // Arrange
        Guide::factory()->create(['experience_years' => 2, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 10, 'is_active' => true]);

        // Act
        $response = $this->getJson('/api/v1/guides?min_experience=5');

        // Assert: Should only return guides with 5+ years experience
        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');

        $experienceYears = collect($response->json('data'))
            ->pluck('experience_years')
            ->toArray();

        $this->assertTrue(min($experienceYears) >= 5);
    }

    public function test_guides_are_sorted_by_experience_descending(): void
    {
        // Arrange
        Guide::factory()->create(['experience_years' => 5, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 10, 'is_active' => true]);
        Guide::factory()->create(['experience_years' => 3, 'is_active' => true]);

        // Act
        $response = $this->getJson('/api/v1/guides');

        // Assert: Check order (10, 5, 3)
        $response->assertStatus(200);

        $experienceYears = collect($response->json('data'))
            ->pluck('experience_years')
            ->toArray();

        $this->assertEquals([10, 5, 3], $experienceYears);
    }
}


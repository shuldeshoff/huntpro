<?php

namespace Tests\Unit;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_guide_has_bookings_relationship(): void
    {
        // Arrange
        $guide = Guide::factory()->create();
        HuntingBooking::factory()->count(3)->create(['guide_id' => $guide->id]);

        // Act
        $bookings = $guide->bookings;

        // Assert
        $this->assertCount(3, $bookings);
        $this->assertInstanceOf(HuntingBooking::class, $bookings->first());
    }

    public function test_is_available_on_returns_true_when_no_booking_exists(): void
    {
        // Arrange
        $guide = Guide::factory()->create();
        $date = '2024-12-25';

        // Act
        $isAvailable = $guide->isAvailableOn($date);

        // Assert
        $this->assertTrue($isAvailable);
    }

    public function test_is_available_on_returns_false_when_booking_exists(): void
    {
        // Arrange
        $guide = Guide::factory()->create();
        $date = '2024-12-25';

        HuntingBooking::factory()->create([
            'guide_id' => $guide->id,
            'date' => $date,
        ]);

        // Act
        $isAvailable = $guide->isAvailableOn($date);

        // Assert
        $this->assertFalse($isAvailable);
    }

    public function test_active_scope_filters_only_active_guides(): void
    {
        // Arrange
        Guide::factory()->count(2)->create(['is_active' => true]);
        Guide::factory()->count(3)->create(['is_active' => false]);

        // Act
        $activeGuides = Guide::active()->get();

        // Assert
        $this->assertCount(2, $activeGuides);
        $this->assertTrue($activeGuides->every(fn($guide) => $guide->is_active === true));
    }

    public function test_min_experience_scope_filters_by_years(): void
    {
        // Arrange
        Guide::factory()->create(['experience_years' => 2]);
        Guide::factory()->create(['experience_years' => 5]);
        Guide::factory()->create(['experience_years' => 10]);

        // Act
        $experiencedGuides = Guide::minExperience(5)->get();

        // Assert
        $this->assertCount(2, $experiencedGuides);
        $this->assertTrue($experiencedGuides->every(fn($guide) => $guide->experience_years >= 5));
    }

    public function test_guide_casts_attributes_correctly(): void
    {
        // Arrange & Act
        $guide = Guide::factory()->create([
            'experience_years' => '5',
            'is_active' => '1',
        ]);

        // Assert
        $this->assertIsInt($guide->experience_years);
        $this->assertIsBool($guide->is_active);
    }
}


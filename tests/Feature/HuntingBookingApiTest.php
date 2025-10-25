<?php

namespace Tests\Feature;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HuntingBookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_booking_successfully(): void
    {
        // Arrange
        $guide = Guide::factory()->create(['is_active' => true]);

        $bookingData = [
            'tour_name' => 'Elk Hunting Adventure',
            'hunter_name' => 'John Hunter',
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 5,
        ];

        // Act
        $response = $this->postJson('/api/v1/bookings', $bookingData);

        // Assert
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'tour_name',
                    'hunter_name',
                    'guide_id',
                    'date',
                    'participants_count',
                    'created_at',
                ]
            ])
            ->assertJson([
                'data' => [
                    'tour_name' => 'Elk Hunting Adventure',
                    'hunter_name' => 'John Hunter',
                    'participants_count' => 5,
                ]
            ]);

        $this->assertDatabaseHas('hunting_bookings', [
            'tour_name' => 'Elk Hunting Adventure',
            'guide_id' => $guide->id,
        ]);
    }

    public function test_cannot_book_guide_on_same_date_twice(): void
    {
        // Arrange: Create guide and existing booking
        $guide = Guide::factory()->create(['is_active' => true]);
        $date = now()->addDays(5)->format('Y-m-d');

        HuntingBooking::factory()->create([
            'guide_id' => $guide->id,
            'date' => $date,
        ]);

        // Act: Try to create another booking for same guide and date
        $response = $this->postJson('/api/v1/bookings', [
            'tour_name' => 'Another Tour',
            'hunter_name' => 'Jane Doe',
            'guide_id' => $guide->id,
            'date' => $date,
            'participants_count' => 3,
        ]);

        // Assert: Should fail with 422
        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Booking conflict detected.',
                'errors' => [
                    'date' => ['The selected guide is already booked for this date.']
                ]
            ]);
    }

    public function test_cannot_book_with_more_than_10_participants(): void
    {
        // Arrange
        $guide = Guide::factory()->create(['is_active' => true]);

        // Act
        $response = $this->postJson('/api/v1/bookings', [
            'tour_name' => 'Big Tour',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 15,
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['participants_count']);
    }

    public function test_cannot_book_with_invalid_guide_id(): void
    {
        // Act
        $response = $this->postJson('/api/v1/bookings', [
            'tour_name' => 'Tour',
            'hunter_name' => 'John Doe',
            'guide_id' => 999, // Non-existent guide
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 5,
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['guide_id']);
    }

    public function test_cannot_book_inactive_guide(): void
    {
        // Arrange: Create inactive guide
        $guide = Guide::factory()->create(['is_active' => false]);

        // Act
        $response = $this->postJson('/api/v1/bookings', [
            'tour_name' => 'Tour',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(5)->format('Y-m-d'),
            'participants_count' => 5,
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['guide_id']);
    }

    public function test_cannot_book_past_date(): void
    {
        // Arrange
        $guide = Guide::factory()->create(['is_active' => true]);

        // Act
        $response = $this->postJson('/api/v1/bookings', [
            'tour_name' => 'Past Tour',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->subDays(1)->format('Y-m-d'),
            'participants_count' => 5,
        ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['date']);
    }

    public function test_validates_required_fields(): void
    {
        // Act
        $response = $this->postJson('/api/v1/bookings', []);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'tour_name',
                'hunter_name',
                'guide_id',
                'date',
                'participants_count',
            ]);
    }
}


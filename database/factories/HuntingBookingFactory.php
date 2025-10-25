<?php

namespace Database\Factories;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HuntingBooking>
 */
class HuntingBookingFactory extends Factory
{
    protected $model = HuntingBooking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_name' => fake()->sentence(3),
            'hunter_name' => fake()->name(),
            'guide_id' => Guide::factory(),
            'date' => fake()->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'participants_count' => fake()->numberBetween(1, 10),
        ];
    }
}


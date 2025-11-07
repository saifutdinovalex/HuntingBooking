<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Guide;
use App\Models\HuntingBooking;
use Illuminate\Database\Eloquent\Factories\Factory;

class HuntingBookingFactory extends Factory
{
    protected $model = HuntingBooking::class;

    public function definition(): array
    {
        return [
            'tour_name' => $this->faker->words(3, true),
            'hunter_name' => $this->faker->name(),
            'guide_id' => Guide::factory(),
            'date' => $this->faker->dateTimeBetween('+1 week', '+1 year')->format('Y-m-d'),
            'participants_count' => $this->faker->numberBetween(1, 10),
        ];
    }
}
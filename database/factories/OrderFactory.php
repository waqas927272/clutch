<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use Carbon\Carbon;

use App\Models\Listing;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $endDate = Carbon::instance($startDate)->addDays($this->faker->numberBetween(2, 30));

        $v = Listing::inRandomOrder()->first();
        $vid = $v ? $v->id : $v;

        $u = User::inRandomOrder()->first();
        $uid = $u ? $u->id : $u;

        return [
            'user_id' => $uid,
            'type' => 'booking',
            'timeframe' => fake()->randomElement(['fixed', 'indefinite']),
            // 'price' => rand(100,99999),

            'listing_id' => $vid,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => fake()->randomElement(['pending', 'approved', 'rejected', 'completed']),
        ];
    }
}

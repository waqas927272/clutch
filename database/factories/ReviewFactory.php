<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */

use App\Models\User;
use App\Models\Order;

class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $u = User::inRandomOrder()->first();
        $uid = $u ? $u->id : $u;

        $o = Order::inRandomOrder()->first();
        $oid = $o ? $o->id : $o;


        return [
            'user_id' => $u,
            'reviewable_type' => Order::class,
            'reviewable_id' => $oid,
            'text' => fake()->paragraph,
            'rating' => fake()->numberBetween(1, 5),
        ];
    }
}

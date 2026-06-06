<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

use App\Models\User;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // random user
        $u = User::inRandomOrder()->first();
        $uid = $u ? $u->id : $u;

        return [
            'user_id' => $uid,
            'transfer_id' => Str::random(10),
            'description' => fake()->paragraph(3, true),
            'status' => fake()->randomElement(['pending', 'completed']),
            'amount' => rand(-20000,20000),
            'date' => fake()->date(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(['motors', 'cars']),
            'price' => fake()->randomFloat(2, 10, 500),
            'user_id' => User::factory(),
        ];
    }
}

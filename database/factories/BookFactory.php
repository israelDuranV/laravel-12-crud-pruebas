<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                'title'  => $this->faker->unique()->sentence(3),
                'author' => $this->faker->name(),
                'stock'  => $this->faker->numberBetween(1, 50),
                'price'  => $this->faker->numberBetween(100, 500),
                'pages'  => $this->faker->numberBetween(50, 500),
                'user_id' => \App\Models\User::factory(), 
        ];
    }
}

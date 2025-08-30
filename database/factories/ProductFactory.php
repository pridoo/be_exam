<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = \App\Models\Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->words(3, true),
            'category' => $this->faker->randomElement(['Electronics', 'Books', 'Clothing', 'Food']),
            'description' => $this->faker->paragraph(),
            'date_time' => $this->faker->dateTimeBetween('-1 years', 'now'),
        ];
    }
}


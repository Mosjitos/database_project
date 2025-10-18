<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(1000, 5000),
            'platform' => $this->faker->randomElement(['PS5', 'PC', 'Xbox']),
            'image_url' => $this->faker->imageUrl(),
            'stock' => $this->faker->numberBetween(1, 100),
        ];
    }
}

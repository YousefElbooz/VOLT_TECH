<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $images = [];
        for ($i = 1; $i <= 11; $i++) {
            $images[] = 'products/image_' . $i . '.jpg';
        }

        $name = $this->faker->words(3, true);

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(100, 9999),
            'description' => $this->faker->paragraph(4),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'image' => $this->faker->randomElement($images),
            'stock' => $this->faker->numberBetween(5, 100),
            'is_active' => true,
        ];
    }
}

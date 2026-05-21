<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            'name' => 'Categoria ' . $this->faker->unique()->numberBetween(100, 99999),
            'description' => $this->faker->paragraph(3),
        ];
    }
}
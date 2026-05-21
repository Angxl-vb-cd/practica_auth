<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    protected $model = Tag::class;

    public function definition(): array
    {
        return [
            // Usamos un número aleatorio masivo combinado con una palabra estática para garantizar unicidad instantánea sin colisiones
            'name' => 'tag_' . $this->faker->unique()->numberBetween(10000, 999999),
        ];
    }
}
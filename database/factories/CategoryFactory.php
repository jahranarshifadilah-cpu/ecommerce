<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
        ];
    }
}use Illuminate\Support\Str;

public function definition(): array
{
    $name = $this->faker->unique()->words(2, true);

    return [
        'name' => $name,
        'slug' => Str::slug($name),
    ];
}


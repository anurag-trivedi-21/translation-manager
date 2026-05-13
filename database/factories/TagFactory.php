<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    protected $model = Tag::class;

    public function definition(): array
    {
        $platforms = ['mobile', 'desktop', 'web', 'tablet', 'api', 'admin'];
        
        return [
            'name' => fake()->unique()->randomElement($platforms) . '_' . fake()->word(),
            'description' => fake()->sentence(),
        ];
    }
}

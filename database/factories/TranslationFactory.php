<?php

namespace Database\Factories;

use App\Models\Locale;
use App\Models\Translation;
use Illuminate\Database\Eloquent\Factories\Factory;

class TranslationFactory extends Factory
{
    protected $model = Translation::class;

    public function definition(): array
    {
        $categories = ['auth', 'validation', 'messages', 'labels', 'buttons', 'errors', 'navigation', 'forms'];
        $category = fake()->randomElement($categories);
        
        return [
            'key' => $category . '.' . fake()->word() . '_' . fake()->word(),
            'value' => fake()->sentence(),
            'locale_id' => Locale::factory(),
        ];
    }
}

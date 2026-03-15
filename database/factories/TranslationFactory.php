<?php

namespace Database\Factories;

use App\Models\Translation;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Translation>
 */
class TranslationFactory extends Factory
{
    protected static $counter = 1; // incremental counter

    public function definition(): array
    {
        return [
            'translation_key' => 'translation_' . self::$counter++, // guarantees uniqueness
            'locale' => fake()->randomElement(['en', 'fr', 'es']),
            'content' => fake()->sentence(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Translation $translation) {
            // Attach 1–3 random tags
            $tags = Tag::inRandomOrder()->take(rand(1, 3))->pluck('id')->toArray();
            $translation->tags()->sync($tags);
        });
    }
}

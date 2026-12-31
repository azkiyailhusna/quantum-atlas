<?php

namespace Database\Factories;

use App\Models\LearningPath;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LearningPath>
 */
class LearningPathFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => str($title)->title()->toString(),
            'slug' => str($title)->slug()->toString(),
            'description' => fake()->paragraph(),
            'level' => fake()->randomElement(['Dasar', 'Menengah', 'Lanjutan', 'Ahli']),
            'is_featured' => fake()->boolean(40),
        ];
    }
}

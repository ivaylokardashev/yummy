<?php

namespace Database\Factories;

use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'category' => fake()->randomElement(Recipe::CATEGORIES),
            'prep_time' => fake()->numberBetween(5, 120),
            'difficulty' => fake()->randomElement(Recipe::DIFFICULTIES),
            'instructions' => fake()->paragraphs(3, true),
            'image' => null,
        ];
    }

    public function easy(): static
    {
        return $this->state(fn (): array => ['difficulty' => 'Easy']);
    }

    public function medium(): static
    {
        return $this->state(fn (): array => ['difficulty' => 'Medium']);
    }

    public function hard(): static
    {
        return $this->state(fn (): array => ['difficulty' => 'Hard']);
    }

    public function breakfast(): static
    {
        return $this->state(fn (): array => ['category' => 'Breakfast']);
    }

    public function lunch(): static
    {
        return $this->state(fn (): array => ['category' => 'Lunch']);
    }

    public function dinner(): static
    {
        return $this->state(fn (): array => ['category' => 'Dinner']);
    }

    public function dessert(): static
    {
        return $this->state(fn (): array => ['category' => 'Dessert']);
    }

    public function withImage(string $path = 'recipes/sample.jpg'): static
    {
        return $this->state(fn (): array => ['image' => $path]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class RecipeSeeder extends Seeder
{
    /**
     * Seed the catalog with a few sample recipes and their images.
     */
    public function run(): void
    {
        $samples = [
            [
                'title' => 'Classic Berry Pancakes',
                'category' => 'Breakfast',
                'prep_time' => 20,
                'difficulty' => 'Easy',
                'instructions' => "Whisk the flour, baking powder, sugar, and salt together.\n"
                    ."Beat in the milk, egg, and melted butter until smooth.\n"
                    ."Cook ladlefuls on a hot griddle until bubbles form, then flip.\n"
                    .'Serve warm with fresh berries and maple syrup.',
                'image' => 'classic-berry-pancakes.jpg',
            ],
            [
                'title' => 'Creamy Tuscan Pasta',
                'category' => 'Dinner',
                'prep_time' => 30,
                'difficulty' => 'Medium',
                'instructions' => "Cook the pasta until al dente and reserve a cup of pasta water.\n"
                    ."Sauté garlic and sun-dried tomatoes in olive oil.\n"
                    ."Add cream, parmesan, and spinach, then simmer until glossy.\n"
                    .'Toss through the pasta, loosening with pasta water as needed.',
                'image' => 'creamy-tuscan-pasta.jpg',
            ],
            [
                'title' => 'Grilled Steak',
                'category' => 'Dinner',
                'prep_time' => 45,
                'difficulty' => 'Hard',
                'instructions' => "Bring the steak to room temperature and season generously.\n"
                    ."Sear over high heat for a deep crust on both sides.\n"
                    ."Rest for ten minutes before slicing against the grain.\n"
                    .'Finish with butter, garlic, and fresh herbs.',
                'image' => 'grilled-steak.jpg',
            ],
        ];

        foreach ($samples as $sample) {
            $source = base_path('design/images/recipes/'.$sample['image']);
            $storedPath = 'recipes/'.$sample['image'];

            if (! is_file($source)) {
                $sample['image'] = null;
            } else {
                Storage::disk('public')->put($storedPath, file_get_contents($source));
                $sample['image'] = $storedPath;
            }

            Recipe::create($sample);
        }
    }
}

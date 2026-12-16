<?php

namespace Database\Seeders;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class RecipeSeeder extends Seeder
{
    /**
     * The demo account the sample recipes are credited to, when it exists.
     */
    private const AUTHOR_EMAIL = 'editor@yummy.test';

    /**
     * Seed the catalog with the sample recipes and their photos.
     *
     * Recipes are matched by title, so running the seeder again updates them instead of adding duplicates.
     */
    public function run(): void
    {
        $author = User::firstWhere('email', self::AUTHOR_EMAIL);

        foreach ($this->samples() as $sample) {
            $sample['image'] = $this->storeImage($sample['image']);

            $recipe = Recipe::firstOrNew(['title' => $sample['title']]);
            $recipe->fill($sample);
            $recipe->author()->associate($author);
            $recipe->save();
        }
    }

    /**
     * Copy a sample photo to the public disk and return its stored path, or null when it is missing.
     */
    private function storeImage(string $fileName): ?string
    {
        $source = base_path('design/images/recipes/'.$fileName);

        if (! is_file($source)) {
            return null;
        }

        $storedPath = 'recipes/'.$fileName;
        Storage::disk('public')->put($storedPath, file_get_contents($source));

        return $storedPath;
    }

    /**
     * The sample recipes, written to match the photos in design/images/recipes.
     *
     * @return list<array{title: string, category: string, prep_time: int, difficulty: string, instructions: string, image: string}>
     */
    private function samples(): array
    {
        return [
            [
                'title' => 'Classic Berry Pancakes',
                'category' => 'Breakfast',
                'prep_time' => 25,
                'difficulty' => 'Easy',
                'image' => 'classic-berry-pancakes.jpg',
                'instructions' => <<<'TEXT'
                    Fluffy golden pancakes stacked high, topped with fresh berries, a sprig of mint and plenty of maple syrup. Makes about 8 pancakes (serves 2–3).

                    Ingredients
                    • 200 g plain flour
                    • 2 tsp baking powder
                    • 1 tbsp sugar
                    • A pinch of salt
                    • 250 ml milk
                    • 1 large egg
                    • 30 g butter, melted, plus extra for the pan
                    • 1 tsp vanilla extract
                    • 150 g strawberries, halved
                    • 100 g blueberries
                    • 80 g raspberries
                    • Maple syrup and fresh mint, to serve

                    Method
                    1. Whisk the flour, baking powder, sugar and salt together in a large bowl.
                    2. In a jug, whisk the milk, egg, melted butter and vanilla.
                    3. Pour the wet ingredients into the dry ones and stir until just combined. A few small lumps are fine — don't overmix.
                    4. Let the batter rest for 5 minutes while you heat a non-stick pan over medium heat and brush it with a little butter.
                    5. Pour about 3 tablespoons of batter per pancake. Cook until bubbles appear on the surface and the edges look set, about 2 minutes.
                    6. Flip and cook for another 1–2 minutes until golden. Keep the cooked pancakes warm in a low oven while you finish the rest.
                    7. Stack the pancakes, pile the berries on top, drizzle generously with maple syrup and finish with a sprig of mint.
                    TEXT,
            ],
            [
                'title' => 'Creamy Tuscan Pasta',
                'category' => 'Dinner',
                'prep_time' => 30,
                'difficulty' => 'Medium',
                'image' => 'creamy-tuscan-pasta.jpg',
                'instructions' => <<<'TEXT'
                    Silky fettuccine in a garlicky parmesan cream sauce with blistered cherry tomatoes, wilted spinach and fresh basil. Serves 4.

                    Ingredients
                    • 400 g fettuccine
                    • 2 tbsp olive oil
                    • 4 garlic cloves, finely chopped
                    • 250 g cherry tomatoes, halved
                    • 300 ml double cream
                    • 60 g parmesan, finely grated, plus extra to serve
                    • 100 g baby spinach
                    • A handful of fresh basil leaves
                    • Salt and freshly ground black pepper

                    Method
                    1. Cook the fettuccine in a large pot of well-salted boiling water until al dente. Reserve a cup of the pasta water, then drain.
                    2. Meanwhile, heat the olive oil in a large frying pan over medium heat. Add the cherry tomatoes cut side down and cook for 3–4 minutes until softened and lightly blistered.
                    3. Add the garlic and cook for 1 minute until fragrant, without letting it brown.
                    4. Pour in the cream and bring to a gentle simmer. Stir in the parmesan until melted and smooth, then season with salt and plenty of black pepper.
                    5. Add the spinach and stir until just wilted, about 1 minute.
                    6. Toss the drained pasta through the sauce, adding splashes of pasta water until it is glossy and coats every strand.
                    7. Serve straight away, topped with fresh basil, extra parmesan and a crack of black pepper.
                    TEXT,
            ],
            [
                'title' => 'Grilled Steak',
                'category' => 'Dinner',
                'prep_time' => 45,
                'difficulty' => 'Hard',
                'image' => 'grilled-steak.jpg',
                'instructions' => <<<'TEXT'
                    A thick, juicy steak with deep char lines and a herby garlic butter finish, served with a crisp side salad. Serves 2.

                    Ingredients
                    • 2 sirloin or rib-eye steaks, about 3 cm thick
                    • 1 tbsp olive oil
                    • Flaky sea salt and freshly ground black pepper
                    • 30 g butter
                    • 2 garlic cloves, lightly crushed
                    • A few sprigs of fresh thyme
                    • 1 tbsp chopped fresh parsley
                    • 2 large handfuls of mixed salad leaves
                    • 8 cherry tomatoes, halved
                    • ½ small red onion, thinly sliced
                    • 1 tbsp extra-virgin olive oil and a squeeze of lemon, for the salad

                    Method
                    1. Take the steaks out of the fridge 30 minutes before cooking. Pat them dry, rub with olive oil and season generously with salt and pepper.
                    2. Heat a grill pan or barbecue until it is smoking hot.
                    3. Lay the steaks on the grill and cook for 2 minutes without moving them. Turn them 90 degrees and cook for 2 more minutes to make crosshatch marks.
                    4. Flip and repeat on the other side. For medium-rare, aim for about 55 °C in the centre; cook a little longer for medium.
                    5. In the last minute, add the butter, garlic and thyme to a small pan, let it foam, then spoon it over the steaks.
                    6. Rest the steaks on a warm plate for 10 minutes, loosely covered with foil.
                    7. Meanwhile, toss the salad leaves, cherry tomatoes and red onion with the extra-virgin olive oil, lemon juice and a pinch of salt.
                    8. Slice the steak against the grain, spoon over the resting juices, scatter with parsley and serve with the salad.
                    TEXT,
            ],
        ];
    }
}

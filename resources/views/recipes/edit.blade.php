<x-layouts.app title="Edit Recipe">
    <div class="mx-auto w-full max-w-5xl">
        <h1 class="font-display text-[32px] font-bold leading-[1.2] text-yummy-text">Edit Recipe</h1>
        <p class="mt-2 text-base text-yummy-muted">Update the recipe details</p>

        <form method="POST" action="{{ route('recipes.update', $recipe) }}" enctype="multipart/form-data" class="mt-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,20rem)_minmax(0,1fr)] lg:items-start">
                <x-recipes.image-upload :recipe="$recipe" />

                <div class="grid grid-cols-1 gap-5">
                    <x-ui.input name="title" label="Title" :value="$recipe->title"
                        placeholder="Enter recipe title" required />

                    <x-ui.select name="category" label="Category" :options="\App\Models\Recipe::CATEGORIES"
                        :value="$recipe->category" placeholder="Select category" required />

                    <x-ui.input name="prep_time" label="Prep Time (minutes)" type="number" min="1"
                        :value="$recipe->prep_time" placeholder="e.g. 30" required />

                    <x-ui.select name="difficulty" label="Difficulty" :options="\App\Models\Recipe::DIFFICULTIES"
                        :value="$recipe->difficulty" placeholder="Select difficulty" required />

                    <x-ui.textarea name="instructions" label="Instructions" rows="8"
                        :value="$recipe->instructions" placeholder="Enter detailed instructions..." required />
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-yummy-border pt-6">
                <x-ui.button :href="route('recipes.show', $recipe)" variant="neutral">Cancel</x-ui.button>
                <x-ui.button type="submit" icon="save">Update Recipe</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.app>

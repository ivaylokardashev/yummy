<x-layouts.app title="Add New Recipe">
    <div class="mx-auto w-full max-w-5xl">
        <h1 class="font-display text-[32px] font-bold leading-[1.2] text-yummy-text">Add New Recipe</h1>
        <p class="mt-2 text-base text-yummy-muted">Share your favorite dish with the community</p>

        <form method="POST" action="{{ route('recipes.store') }}" enctype="multipart/form-data" class="mt-8">
            @csrf

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,20rem)_minmax(0,1fr)] lg:items-start">
                <x-recipes.image-upload />

                <div class="grid grid-cols-1 gap-5">
                    <x-ui.input name="title" label="Title" placeholder="Enter recipe title" required />

                    <x-ui.select name="category" label="Category" :options="\App\Models\Recipe::CATEGORIES"
                        placeholder="Select category" required />

                    <x-ui.input name="prep_time" label="Prep Time (minutes)" type="number" min="1"
                        placeholder="e.g. 30" required />

                    <x-ui.select name="difficulty" label="Difficulty" :options="\App\Models\Recipe::DIFFICULTIES"
                        placeholder="Select difficulty" required />

                    <x-ui.textarea name="instructions" label="Instructions" rows="8"
                        placeholder="Enter detailed instructions..." required />
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-yummy-border pt-6">
                <x-ui.button :href="route('recipes.index')" variant="neutral">Cancel</x-ui.button>
                <x-ui.button type="submit" icon="save">Save Recipe</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.app>

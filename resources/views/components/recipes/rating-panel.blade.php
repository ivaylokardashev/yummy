@props(['recipe', 'userScore' => null])

@php
    $selectedScore = (int) old('score', $userScore);
@endphp

<section id="rate" aria-labelledby="rate-heading"
    class="mt-6 scroll-mt-24 rounded-xl border border-yummy-border bg-white p-5 shadow-card sm:px-7 sm:py-6">
    <h2 id="rate-heading" class="font-display text-2xl font-bold text-yummy-text">Rate this recipe</h2>

    @guest
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-yummy-border bg-yummy-background px-4 py-3.5">
            <p class="text-sm text-yummy-muted">Log in to rate this recipe and help other cooks.</p>
            <x-ui.button :href="route('recipes.rate', $recipe)" variant="neutral" size="sm" icon="log-in">Log in to rate</x-ui.button>
        </div>
    @else
        @if ($userScore)
            <p class="mt-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FBF3EA] px-2.5 py-0.5 text-xs font-semibold text-yummy-primary">
                    <x-ui.icon name="star" class="size-3.5 fill-current" />
                    Your rating: {{ $userScore }} {{ Str::plural('star', $userScore) }}
                </span>
            </p>
        @else
            <p class="mt-1 text-sm text-yummy-muted">Tried it? Let others know how it turned out.</p>
        @endif

        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-3">
            <form method="POST" action="{{ route('recipes.rating.update', $recipe) }}"
                class="flex w-full flex-wrap items-center gap-x-4 gap-y-3 sm:w-auto">
                @csrf
                @method('PUT')

                <fieldset @error('score') aria-invalid="true" aria-describedby="score-error" @enderror>
                    <legend class="sr-only">Your rating</legend>

                    <div class="star-input flex gap-1">
                        @for ($star = 1; $star <= 5; $star++)
                            <input type="radio" id="score-{{ $star }}" name="score" class="sr-only" value="{{ $star }}" @checked($selectedScore === $star)>
                            <label for="score-{{ $star }}"
                                class="cursor-pointer rounded-lg p-0.5 leading-none transition-transform hover:scale-110">
                                <x-ui.icon name="star" class="size-9 sm:size-8" />
                                <span class="sr-only">{{ $star }} {{ Str::plural('star', $star) }}</span>
                            </label>
                        @endfor
                    </div>
                </fieldset>

                <x-ui.button type="submit" icon="check" class="w-full sm:w-auto">
                    {{ $userScore ? 'Update rating' : 'Save rating' }}
                </x-ui.button>
            </form>

            @if ($userScore)
                <form method="POST" action="{{ route('recipes.rating.destroy', $recipe) }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg px-1 py-2 text-[13px] font-semibold text-yummy-muted transition-colors hover:text-yummy-danger focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yummy-primary">
                        <x-ui.icon name="x" class="size-4" />
                        Remove my rating
                    </button>
                </form>
            @endif
        </div>

        @error('score')
            <p id="score-error" class="mt-2 flex items-center gap-1.5 text-xs font-medium text-red-700">
                <x-ui.icon name="circle-alert" class="size-4" />
                {{ $message }}
            </p>
        @enderror
    @endguest
</section>

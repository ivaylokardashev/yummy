@props(['type', 'value'])

@php
    $categoryColors = [
        'Breakfast' => 'bg-category-breakfast-bg text-category-breakfast-text',
        'Lunch' => 'bg-category-lunch-bg text-category-lunch-text',
        'Dinner' => 'bg-category-dinner-bg text-category-dinner-text',
        'Dessert' => 'bg-category-dessert-bg text-category-dessert-text',
    ];

    $difficultyColors = [
        'Easy' => 'bg-difficulty-easy-bg text-difficulty-easy-text',
        'Medium' => 'bg-difficulty-medium-bg text-difficulty-medium-text',
        'Hard' => 'bg-difficulty-hard-bg text-difficulty-hard-text',
    ];

    $difficultyIcons = [
        'Easy' => 'leaf',
        'Medium' => 'chart',
        'Hard' => 'flame',
    ];

    $colors = $type === 'category'
        ? ($categoryColors[$value] ?? 'bg-yummy-background text-yummy-text')
        : ($difficultyColors[$value] ?? 'bg-yummy-background text-yummy-text');
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold', $colors]) }}>
    @if ($type === 'difficulty' && isset($difficultyIcons[$value]))
        <x-ui.icon :name="$difficultyIcons[$value]" class="size-3.5" />
    @endif
    {{ $value }}
</span>

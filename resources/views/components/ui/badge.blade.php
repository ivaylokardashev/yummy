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

    $roleColors = [
        'Reader' => 'bg-role-reader-bg text-role-reader-text',
        'Editor' => 'bg-role-editor-bg text-role-editor-text',
        'Admin' => 'bg-role-admin-bg text-role-admin-text',
    ];

    $palette = match ($type) {
        'category' => $categoryColors,
        'role' => $roleColors,
        default => $difficultyColors,
    };

    $colors = $palette[$value] ?? 'bg-yummy-background text-yummy-text';
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold', $colors]) }}>
    @if ($type === 'difficulty' && isset($difficultyIcons[$value]))
        <x-ui.icon :name="$difficultyIcons[$value]" class="size-3.5" />
    @endif
    {{ $value }}
</span>

<?php

namespace App\Models;

use Database\Factories\RecipeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recipe extends Model
{
    /** @use HasFactory<RecipeFactory> */
    use HasFactory;

    /**
     * The recipe categories available in the catalog.
     *
     * @var list<string>
     */
    public const CATEGORIES = ['Breakfast', 'Lunch', 'Dinner', 'Dessert'];

    /**
     * The recipe difficulty levels available in the catalog.
     *
     * @var list<string>
     */
    public const DIFFICULTIES = ['Easy', 'Medium', 'Hard'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'category',
        'prep_time',
        'difficulty',
        'instructions',
        'image',
    ];

    /**
     * Get the user who created the recipe.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prep_time' => 'integer',
        ];
    }
}

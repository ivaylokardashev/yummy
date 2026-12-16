<?php

namespace App\Models;

use Database\Factories\RecipeFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * Get the ratings given to the recipe.
     *
     * @return HasMany<Rating, $this>
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Get the comments on the recipe.
     *
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get the users who saved the recipe as a favorite.
     *
     * @return BelongsToMany<User, $this>
     */
    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    /**
     * Add an `is_favorite` flag telling whether the given user saved each recipe.
     *
     * @param  Builder<Recipe>  $query
     */
    #[Scope]
    protected function withFavoriteFlagFor(Builder $query, ?User $user): void
    {
        if ($user === null) {
            return;
        }

        $query->withExists(['favoritedBy as is_favorite' => fn (Builder $query) => $query->whereKey($user->id)]);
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

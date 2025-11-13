<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class RecipeIngredient extends Model
{
    use HasFactory, SoftDeletes;

    // you must add this fillable property to allow mass assignment

    /*
     * protected $fillable = [
     *     'recipe_id',
     *     'ingredient_id',
     * ];
     */

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class, 'ingredient_id');
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(recipe::class, 'recipe_id');
    }
}

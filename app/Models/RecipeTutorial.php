<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class RecipeIngredient extends Model  // the name class of model is not correct it should be RecipeTutorial
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        // should be ad 'recipe_id' to allow mass assignment
    ];

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }
}

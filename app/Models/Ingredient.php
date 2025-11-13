<?php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;  // this is not used beacuse of no slug generation

class Ingredient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'photo',
    ];

    public function RecipeIngredients(): HasMany
    {
        return $this->hasMany(Recipe::class);  // this is not correct, should be RecipeIngredient::class because an ingredient has many recipe ingredients
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Composition extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
    ];

    public function recipes()
    {
        return $this->belongsToMany(Recipe::class, 'composition_recipe')
                    ->withPivot('quantity', 'unit')
                    ->withTimestamps();
    }

    public function getEscandallCostAttribute()
    {
        $totalCost = 0;
        foreach ($this->recipes as $recipe) {
            $pivotQuantity = $recipe->pivot->quantity;
            $pivotUnit = $recipe->pivot->unit;
            
            $costPerGram = $recipe->cost_per_gram; // We will create this accessor in Recipe
            
            // Standardize quantity to grams/ml
            $quantityInGrams = $pivotQuantity;
            if (in_array($pivotUnit, ['kg', 'Litre'])) {
                $quantityInGrams = $pivotQuantity * 1000;
            } elseif ($pivotUnit == 'c/S') {
                $quantityInGrams = $pivotQuantity * 15;
            }

            $totalCost += ($quantityInGrams * $costPerGram);
        }

        return round($totalCost, 2);
    }
}

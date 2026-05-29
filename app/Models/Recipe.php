<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'family',
        'prep_time',
        'cook_time',
        'oven_temp',
        'difficulty',
        'portions',
        'allergens',
        'shelf_life',
        'technical_params',
    ];

    protected $casts = [
        'allergens' => 'array',
        'technical_params' => 'array',
    ];

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'ingredient_recipe')
                    ->withPivot('id', 'quantity', 'unit', 'sub_elaboration')
                    ->withTimestamps()
                    ->orderBy('ingredient_recipe.id', 'asc');
    }

    public function steps()
    {
        return $this->hasMany(ElaborationStep::class)->orderBy('id', 'asc');
    }

    public function compositions()
    {
        return $this->belongsToMany(Composition::class, 'composition_recipe')
                    ->withTimestamps();
    }
    
    /**
     * Calcula el cost total de l'escandall d'aquesta recepta
     */
    public function getEscandallCostAttribute()
    {
        $totalCost = 0;
        foreach ($this->ingredients as $ingredient) {
            $pivotQuantity = $ingredient->pivot->quantity;
            $pivotUnit = $ingredient->pivot->unit;
            
            $basePrice = $ingredient->price;
            $baseUnit = $ingredient->measure_unit;

            // Lògica de conversió
            $cost = $this->calculateCost($basePrice, $baseUnit, $pivotQuantity, $pivotUnit);
            $totalCost += $cost;
        }

        return round($totalCost, 2);
    }

    public function calculateCost($basePrice, $baseUnit, $recipeQuantity, $recipeUnit)
    {
        // Standaritzar a mesures comunes per operar.
        // Assumim que kg i Litre són "1000", uni és "1", gr i ml són "1".
        // c/S ho declarem com uns 15gr/15ml.
        
        $multiplier = 1;
        
        // Convertim el "cost base" a cost per la unitat més petita (gram o mil·lilitre o la unitat mateix)
        $costPerSmallUnit = $basePrice; 
        if (in_array($baseUnit, ['kg', 'Litre'])) {
            $costPerSmallUnit = $basePrice / 1000;
        }

        // Convertim la quantitat de la recepta a la unitat més petita (grams o mililitres o unis)
        $quantityInSmallUnits = $recipeQuantity;
        if (in_array($recipeUnit, ['kg', 'Litre'])) {
            $quantityInSmallUnits = $recipeQuantity * 1000;
        } elseif ($recipeUnit == 'c/S') {
            $quantityInSmallUnits = $recipeQuantity * 15; // 1 c/S = 15 gr / 15 ml
        }
        
        return $quantityInSmallUnits * $costPerSmallUnit;
    }

    /**
     * Calcula el pes total de la recepta sumant els ingredients
     */
    public function getTotalWeightAttribute()
    {
        $totalWeight = 0;
        foreach ($this->ingredients as $ingredient) {
            $pivotQuantity = $ingredient->pivot->quantity;
            $pivotUnit = $ingredient->pivot->unit;
            
            // Convert everything to grams (or ml, treated as grams for cost)
            $quantityInGrams = $pivotQuantity;
            if (in_array($pivotUnit, ['kg', 'Litre'])) {
                $quantityInGrams = $pivotQuantity * 1000;
            } elseif ($pivotUnit == 'c/S') {
                $quantityInGrams = $pivotQuantity * 15;
            }
            
            $totalWeight += $quantityInGrams;
        }

        // Return at least 1 to avoid division by zero
        return $totalWeight > 0 ? $totalWeight : 1;
    }

    /**
     * Calcula a quant surt cada gram d'aquesta recepta
     */
    public function getCostPerGramAttribute()
    {
        $totalCost = $this->escandall_cost;
        $totalWeight = $this->total_weight;
        
        return $totalCost / $totalWeight;
    }
}

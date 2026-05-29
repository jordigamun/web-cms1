<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipe::orderBy('title');
        
        if ($request->has('category')) {
            $query->where('category', $request->query('category'));
        }
        
        $recipes = $query->get();
        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $availableIngredients = Ingredient::orderBy('name')->get();
        return view('recipes.create', compact('availableIngredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'family' => 'nullable|string',
            'prep_time' => 'nullable|integer|min:0',
            'cook_time' => 'nullable|integer|min:0',
            'oven_temp' => 'nullable|integer|min:0',
            'difficulty' => 'required|in:Bàsic,Mitja,Avançat',
            'portions' => 'required|integer|min:1',
            'allergens' => 'nullable|array',
            'shelf_life' => 'nullable|string|max:255',
            'technical_params' => 'nullable|array'
        ]);

        $recipe = Recipe::create($validated);

        // Sync ingredients if they exist
        if ($request->has('ingredients')) {
            foreach ($request->ingredients as $in) {
                if(!empty($in['ingredient_id']) && !empty($in['quantity'])) {
                    $recipe->ingredients()->attach($in['ingredient_id'], [
                        'quantity' => $in['quantity'],
                        'unit' => $in['unit'],
                        'sub_elaboration' => $in['sub_elaboration'] ?? null
                    ]);
                }
            }
        }

        // Save steps if exist
        if ($request->has('steps')) {
            foreach ($request->steps as $index => $step) {
                if(!empty($step['description'])) {
                    $photoPath = null;
                    if (isset($step['photo']) && $step['photo']->isValid()) {
                        $photoPath = $step['photo']->store('elaborations', 'public');
                    }

                    $recipe->steps()->create([
                        'step_number' => $index + 1,
                        'description' => $step['description'],
                        'photo' => $photoPath,
                        'sub_elaboration' => $step['sub_elaboration'] ?? null
                    ]);
                }
            }
        }

        return redirect()->route('recipes.index')->with('success', 'Recepta creada correctament.');
    }

    public function show(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'steps']);
        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'steps']);
        $availableIngredients = Ingredient::orderBy('name')->get();
        return view('recipes.create', compact('recipe', 'availableIngredients'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'family' => 'nullable|string',
            'prep_time' => 'nullable|integer|min:0',
            'cook_time' => 'nullable|integer|min:0',
            'oven_temp' => 'nullable|integer|min:0',
            'difficulty' => 'required|in:Bàsic,Mitja,Avançat',
            'portions' => 'required|integer|min:1',
            'allergens' => 'nullable|array',
            'shelf_life' => 'nullable|string|max:255',
            'technical_params' => 'nullable|array'
        ]);

        // If no allergens were checked, the array won't be present in the request. Set it to empty.
        if (!$request->has('allergens')) {
            $validated['allergens'] = [];
        }

        $recipe->update($validated);

        $recipe->ingredients()->detach();
        if ($request->has('ingredients')) {
            foreach ($request->ingredients as $in) {
                if(!empty($in['ingredient_id']) && !empty($in['quantity'])) {
                    $recipe->ingredients()->attach($in['ingredient_id'], [
                        'quantity' => $in['quantity'],
                        'unit' => $in['unit'],
                        'sub_elaboration' => $in['sub_elaboration'] ?? null
                    ]);
                }
            }
        }

        // Since steps can be dynamic and have file uploads, 
        // the easiest crude way is to delete them all (and ideally their photos) and recreate
        // Or update existing and adding new. For simplicity with file uploads, let's keep existing photos if not replaced.
        // Actually to do this right, we will delete removed ones, update existing ones, and create new ones.
        // We will receive an array of 'steps'
        
        $submittedStepIds = [];
        if ($request->has('steps')) {
            foreach ($request->steps as $index => $step) {
                if(!empty($step['description'])) {
                    $stepModel = null;
                    if(!empty($step['id'])) {
                        $stepModel = $recipe->steps()->find($step['id']);
                        $submittedStepIds[] = $step['id'];
                    }

                    $photoPath = $stepModel ? $stepModel->photo : null;
                    
                    if (isset($step['photo']) && $step['photo']->isValid()) {
                        $photoPath = $step['photo']->store('elaborations', 'public');
                    }

                    if($stepModel) {
                        $stepModel->update([
                            'step_number' => $index + 1,
                            'description' => $step['description'],
                            'photo' => $photoPath,
                            'sub_elaboration' => $step['sub_elaboration'] ?? null
                        ]);
                    } else {
                        $newStep = $recipe->steps()->create([
                            'step_number' => $index + 1,
                            'description' => $step['description'],
                            'photo' => $photoPath,
                            'sub_elaboration' => $step['sub_elaboration'] ?? null
                        ]);
                        $submittedStepIds[] = $newStep->id;
                    }
                }
            }
        }
        
        // Remove steps that were deleted
        $recipe->steps()->whereNotIn('id', $submittedStepIds)->delete();

        return redirect()->route('recipes.show', $recipe)->with('success', 'Recepta actualitzada.');
    }

    public function destroy(Recipe $recipe)
    {
        $recipe->delete();
        return redirect()->route('recipes.index')->with('success', 'Recepta eliminada.');
    }

    public function print(Recipe $recipe)
    {
        $recipe->load(['ingredients', 'steps']);
        return view('recipes.print', compact('recipe'));
    }

    public function escandall(Recipe $recipe)
    {
        $recipe->load(['ingredients']);
        return view('recipes.escandall', compact('recipe'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Composition;
use App\Models\Recipe;
use Illuminate\Http\Request;

class CompositionController extends Controller
{
    public function index()
    {
        $compositions = Composition::with('recipes')->orderBy('name')->get();
        return view('compositions.index', compact('compositions'));
    }

    public function create()
    {
        $availableRecipes = Recipe::orderBy('title')->get();
        return view('compositions.create', compact('availableRecipes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:pre-postre,postre,petit-fours',
            'description' => 'nullable|string',
            'recipes' => 'nullable|array',
            'recipes.*.recipe_id' => 'required_with:recipes|exists:recipes,id',
            'recipes.*.quantity' => 'required_with:recipes|numeric|min:0',
            'recipes.*.unit' => 'required_with:recipes|string'
        ]);

        $composition = Composition::create($validated);

        if ($request->has('recipes')) {
            foreach ($request->recipes as $rec) {
                if(!empty($rec['recipe_id']) && !empty($rec['quantity'])) {
                    $composition->recipes()->attach($rec['recipe_id'], [
                        'quantity' => $rec['quantity'],
                        'unit' => $rec['unit']
                    ]);
                }
            }
        }

        return redirect()->route('compositions.index')->with('success', 'Elaboració creada correctament.');
    }

    public function show(Composition $composition)
    {
        $composition->load('recipes.ingredients');
        return view('compositions.show', compact('composition'));
    }

    public function edit(Composition $composition)
    {
        $composition->load('recipes');
        $availableRecipes = Recipe::orderBy('title')->get();
        return view('compositions.create', compact('composition', 'availableRecipes'));
    }

    public function update(Request $request, Composition $composition)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:pre-postre,postre,petit-fours',
            'description' => 'nullable|string',
            'recipes' => 'nullable|array',
            'recipes.*.recipe_id' => 'required_with:recipes|exists:recipes,id',
            'recipes.*.quantity' => 'required_with:recipes|numeric|min:0',
            'recipes.*.unit' => 'required_with:recipes|string'
        ]);

        $composition->update($validated);

        $syncData = [];
        if ($request->has('recipes')) {
            foreach ($request->recipes as $rec) {
                if(!empty($rec['recipe_id']) && !empty($rec['quantity'])) {
                    $syncData[$rec['recipe_id']] = [
                        'quantity' => $rec['quantity'],
                        'unit' => $rec['unit']
                    ];
                }
            }
        }
        $composition->recipes()->sync($syncData);

        return redirect()->route('compositions.index')->with('success', 'Elaboració actualitzada correctament.');
    }

    public function destroy(Composition $composition)
    {
        $composition->delete();
        return redirect()->route('compositions.index')->with('success', 'Elaboració esborrada correctament.');
    }

    public function print(Composition $composition)
    {
        // Load recipes with their ingredients and steps so we can display them completely
        $composition->load(['recipes.ingredients', 'recipes.steps']);
        return view('compositions.print', compact('composition'));
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\CompositionController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

// Ruta fallback para servir imágenes de almacenamiento en entornos sin enlaces simbólicos
Route::get('storage/{path}', function ($path) {
    // 1. Intentar obtener el archivo de storage/app/public/
    $storagePath = storage_path('app/public/' . $path);
    if (File::exists($storagePath)) {
        return Response::file($storagePath, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
    
    // 2. Retrocompatibilidad: Intentar obtener el archivo de public/storage/ anterior
    $publicStoragePath = public_path('storage/' . $path);
    if (File::exists($publicStoragePath)) {
        return Response::file($publicStoragePath, [
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
    
    abort(404);
})->where('path', '.*');

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // User Management (Admin Only)
    Route::resource('users', UserController::class)->except(['show']);

    // Manage Recipes & Ingredients (Normal, Admin)
    Route::middleware('can:manage-recipes-ingredients')->group(function () {
        Route::get('ingredients/reset-table', function() {
            \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            \App\Models\Ingredient::truncate();
            \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return redirect()->route('ingredients.index')->with('success', 'La taula d\'ingredients s\'ha buidat i resetejat completament.');
        });
        Route::post('ingredients/import', [IngredientController::class, 'import'])->name('ingredients.import');
        Route::delete('ingredients/bulk-destroy', [IngredientController::class, 'bulkDestroy'])->name('ingredients.bulk-destroy');
        
        Route::resource('ingredients', IngredientController::class)->except(['index']);
        Route::resource('recipes', RecipeController::class)->except(['index', 'show']);
        Route::resource('compositions', CompositionController::class)->except(['index', 'show']);
    });

    // Common routes for all authenticated users (Basic, Normal, Admin)
    Route::get('recipes/{recipe}/print', [RecipeController::class, 'print'])->name('recipes.print');
    Route::get('recipes/{recipe}/escandall', [RecipeController::class, 'escandall'])->name('recipes.escandall');
    Route::get('recipes', [RecipeController::class, 'index'])->name('recipes.index');
    Route::get('recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');
    
    Route::get('compositions/{composition}/print', [CompositionController::class, 'print'])->name('compositions.print');
    Route::get('compositions', [CompositionController::class, 'index'])->name('compositions.index');
    Route::get('compositions/{composition}', [CompositionController::class, 'show'])->name('compositions.show');

    Route::get('ingredients', [IngredientController::class, 'index'])->name('ingredients.index');
});

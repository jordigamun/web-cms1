<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::orderBy('name')->paginate(15);
        return view('ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('ingredients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'measure_unit' => 'required|in:kg,Litre,uni,gr,ml,c/S',
        ]);

        Ingredient::create($validated);
        return redirect()->route('ingredients.index')->with('success', 'Ingredient afegit correctament.');
    }

    public function edit(Ingredient $ingredient)
    {
        return view('ingredients.create', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'measure_unit' => 'required|in:kg,Litre,uni,gr,ml,c/S',
        ]);

        $ingredient->update($validated);
        return redirect()->route('ingredients.index')->with('success', 'Ingredient actualitzat correctament.');
    }

    public function destroy(Ingredient $ingredient)
    {
        $ingredient->delete();
        return redirect()->route('ingredients.index')->with('success', 'Ingredient esborrat.');
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'exists:ingredients,id',
        ]);

        Ingredient::whereIn('id', $request->ids)->delete();

        return redirect()->route('ingredients.index')->with('success', count($request->ids) . ' ingredients esborrats correctament.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt'
        ]);

        $file = $request->file('csv_file');
        
        $handle = fopen($file->getRealPath(), 'r');
        $isFirstLine = true;

        $imported = 0;
        
        // LLegim tot el contingut i el convertim a UTF-8 per evitar errors amb accents i la 'ç'
        $content = file_get_contents($file->getRealPath());
        $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');
        
        // LLegim com a línies directament per evitar el bug de fgetcsv amb mac/windows excel
        $lines = preg_split("/\r\n|\n|\r/", $content);
        $lines = array_filter($lines, function($value) { return $value !== ''; });
        
        $isFirstLine = true;
        foreach ($lines as $line) {
            // Netejar BOM si l'arxiu és UTF-8 amb BOM
            if ($isFirstLine) {
                $line = preg_replace('/^[\xef\xbb\xbf]/', '', $line);
            }

            // Detectar separador
            $separator = ',';
            if (strpos($line, ';') !== false) {
                $separator = ';';
            } elseif (strpos($line, "\t") !== false) {
                $separator = "\t";
            }

            $data = str_getcsv($line, $separator);

            if ($isFirstLine) {
                $isFirstLine = false;
                // Si la primera línia té 'Nom', la saltem
                if (isset($data[0]) && (stripos(trim($data[0]), 'nom') !== false || stripos(trim($data[0]), 'name') !== false)) {
                    continue;
                }
            }

            if (count($data) >= 4) {
                $name = trim($data[0]);
                $category = trim($data[1]);
                $unitRaw = trim($data[2]);
                
                // Neteja extrema del preu: ens quedem només amb números i , o .
                $priceRaw = trim($data[3]);
                $priceClean = preg_replace('/[^\d.,]/', '', $priceRaw); 
                $price = str_replace(',', '.', $priceClean);

                // Fem un text combinat amb la columna 2, 3 i fins i tot el nom del producte per trobar la unitat amagada
                $combinedText = strtolower($name . ' ' . trim($data[2] ?? '') . ' ' . trim($data[3] ?? ''));
                // Traiem els espais per si han posat "k g" o "kilo gram"
                $textNoSpaces = str_replace(' ', '', $combinedText);
                
                $unit = 'uni'; // per defecte
                
                // Busquem de forma molt agressiva
                if (strpos($textNoSpaces, 'kg') !== false || strpos($combinedText, 'kilo') !== false || strpos($combinedText, 'quilo') !== false) {
                    $unit = 'kg';
                } elseif (strpos($textNoSpaces, 'gr') !== false || strpos($combinedText, 'gram') !== false || preg_match('/\b[0-9]+g\b/', $textNoSpaces)) {
                    $unit = 'gr';
                } elseif (strpos($textNoSpaces, 'litre') !== false || strpos($textNoSpaces, 'litres') !== false || preg_match('/\b[0-9]+l\b/', $textNoSpaces)) {
                    $unit = 'Litre';
                } elseif (strpos($textNoSpaces, 'ml') !== false) {
                    $unit = 'ml';
                } elseif (strpos($textNoSpaces, 'c/s') !== false || strpos($textNoSpaces, 'cs') !== false || strpos($combinedText, 'cullera') !== false) {
                    $unit = 'c/S';
                } elseif (strpos($textNoSpaces, 'uni') !== false || strpos($combinedText, 'unitat') !== false) {
                    $unit = 'uni';
                }

                if (!empty($name) && is_numeric($price)) {
                    Ingredient::updateOrCreate(
                        ['name' => $name],
                        [
                            'category' => $category,
                            'price' => $price,
                            'measure_unit' => $unit
                        ]
                    );
                    $imported++;
                }
            }
        }

        return redirect()->route('ingredients.index')->with('success', "$imported ingredients importats o actualitzats correctament.");
    }
}

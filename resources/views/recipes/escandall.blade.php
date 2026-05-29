<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escandall - {{ $recipe->title }}</title>
    <!-- Bootstrap per utilitats de marge, padding i d-flex -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #fff; 
            color: #000;
        }
        .print-container { 
            max-width: 900px; 
            margin: 0 auto; 
            padding: 20px; 
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        
        table, th, td {
            border: 1px solid #000;
        }
        
        td, th {
            padding: 8px 12px;
            vertical-align: middle;
        }

        .bg-gray {
            background-color: #e6e6e6 !important;
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }

        .font-weight-bold {
            font-weight: bold;
        }

        .no-print {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            text-align: center;
        }

        @media print {
            .no-print { display: none !important; }
            body { font-size: 12pt; }
            .page-break { page-break-before: always; }
            .print-no-border {
                border: none !important;
                background: transparent !important;
                box-shadow: none !important;
                padding: 0 !important;
                -webkit-appearance: none;
                -moz-appearance: none;
                appearance: none;
            }
            .print-no-border::-webkit-inner-spin-button, 
            .print-no-border::-webkit-outer-spin-button { 
                -webkit-appearance: none; 
                margin: 0; 
            }
        }

        .logo-container {
            width: 80px; 
            height: 80px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin-right: 15px;
        }

        .logo-img {
            max-width: 100%; 
            max-height: 100%;
            object-fit: contain;
        }
        
        .totals-box {
            border: 2px solid #000;
            padding: 15px;
            margin-top: 20px;
            background-color: #f9f9f9 !important;
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }
        
        .totals-box h4 {
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="print-container">
    <div class="no-print">
        <h4 class="mb-3">Escandall - Eines d'Impressió / PDF</h4>
        <p>Aquesta vista està pensada per imprimir els costos de la recepta (Escandall).</p>
        <div>
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-file-pdf"></i> Generar PDF / Imprimir Escandall</button>
            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Tornar</a>
        </div>
    </div>
    
    <!-- Master Table per repetir la capçalera a cada pàgina -->
    <table style="width: 100%; border: none; margin-bottom: 0;">
        <thead style="display: table-header-group; border: none;">
            <tr>
                <td style="border: none; padding: 0; padding-top: 15px; padding-bottom: 35px;">
                    <!-- Header Table -->
                    <table style="margin-bottom: 0;">
                        <tr>
                            <td style="width: 50%; padding: 15px;">
                                <div class="d-flex align-items-center">
                                    <div class="logo-container">
                                        <img src="{{ asset('images/logo.png') }}" class="logo-img" alt="Logo La Pastisseria de Gamundi">
                                    </div>
                                    <h5 class="mb-0 font-weight-bold text-uppercase" style="font-size: 1.1rem; line-height: 1.4;">LA PASTISSERIA<br>D'EN JORDI GAMUNDI</h5>
                                </div>
                            </td>
                            <td style="width: 50%; padding: 15px; vertical-align: middle;">
                                <h5 class="mb-0 font-weight-bold text-uppercase" style="font-size: 1.1rem; line-height: 1.4;">FULL DE COSTOS<br>ESCANDALL</h5>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </thead>
        <tbody style="display: table-row-group; border: none;">
            <tr>
                <td style="border: none; padding: 0;">
                    
                    <!-- Info Block -->
                    <table>
                        <tr>
                            <td class="bg-gray font-weight-bold" style="width: 20%;">Nom Elaboració</td>
                            <td style="width: 50%;">{{ $recipe->title }}</td>
                            <td class="bg-gray font-weight-bold" style="width: 15%;">Racions</td>
                            <td style="width: 15%; text-align: center;"><span class="font-weight-bold">{{ $recipe->portions }}</span></td>
                        </tr>
                        <tr>
                            <td class="bg-gray font-weight-bold">Categoria</td>
                            <td>{{ $recipe->category }}</td>
                            <td class="bg-gray font-weight-bold">Data</td>
                            <td class="text-center">{{ date('d/m/Y') }}</td>
                        </tr>
                    </table>

                    <h5 class="font-weight-bold mt-4 mb-3 text-uppercase">Desglossament d'Ingredients</h5>
                    <!-- Ingredients Cost Table -->
                    <table style="border: 1px solid black;">
                        <thead>
                            <tr>
                                <th class="bg-gray font-weight-bold">Ingredient</th>
                                <th class="bg-gray font-weight-bold text-right">Quantitat</th>
                                <th class="bg-gray font-weight-bold text-right">Cost Unitari Base</th>
                                <th class="bg-gray font-weight-bold text-right">Cost Total d'Ingredient</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $summedIngredients = [];
                                foreach($recipe->ingredients as $in) {
                                    $id = $in->id;
                                    
                                    // Normalize quantity to small units (gr, ml, uni)
                                    $qty = $in->pivot->quantity;
                                    $unit = $in->pivot->unit;
                                    
                                    $normalizedQty = $qty;
                                    if (in_array($unit, ['kg', 'Litre'])) {
                                        $normalizedQty = $qty * 1000;
                                    } elseif ($unit == 'c/S') {
                                        $normalizedQty = $qty * 15;
                                    }
                                    
                                    $cost = $recipe->calculateCost($in->price, $in->measure_unit, $qty, $unit);
                                    
                                    if (!isset($summedIngredients[$id])) {
                                        $summedIngredients[$id] = [
                                            'name' => $in->name,
                                            'price' => $in->price,
                                            'measure_unit' => $in->measure_unit,
                                            'total_small_qty' => 0,
                                            'total_cost' => 0,
                                            'small_unit_label' => in_array($in->measure_unit, ['kg', 'gr']) ? 'gr' : (in_array($in->measure_unit, ['Litre', 'ml']) ? 'ml' : 'uni')
                                        ];
                                    }
                                    
                                    $summedIngredients[$id]['total_small_qty'] += $normalizedQty;
                                    $summedIngredients[$id]['total_cost'] += $cost;
                                }
                            @endphp

                            @foreach($summedIngredients as $ing)
                            <tr>
                                <td>{{ $ing['name'] }}</td>
                                <td class="text-right">
                                    {{ rtrim(rtrim(number_format($ing['total_small_qty'], 3), '0'), '.') }} {{ $ing['small_unit_label'] }}
                                </td>
                                <td class="text-right text-muted">{{ number_format($ing['price'], 2) }} € / {{ $ing['measure_unit'] }}</td>
                                <td class="text-right font-weight-bold">{{ number_format($ing['total_cost'], 2) }} €</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Totals -->
                    <div class="row">
                        <div class="col-7 offset-5">
                            <div class="totals-box">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="font-weight-bold">Cost Total Recepta:</span>
                                    <span class="font-weight-bold" style="font-size: 1.2rem;" id="print-total-cost" data-cost="{{ $recipe->escandall_cost }}">{{ number_format($recipe->escandall_cost, 2) }} €</span>
                                </div>
                                <div class="d-flex justify-content-between mt-3">
                                    <span class="font-weight-bold">Cost per Racció / Unitat ({{ $recipe->portions }}):</span>
                                    <span class="font-weight-bold text-danger" style="font-size: 1.4rem;" id="print-portion-cost" data-portions="{{ $recipe->portions }}">{{ number_format($recipe->escandall_cost / $recipe->portions, 2) }} €</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    // La lògica de càlcul de PVP s'ha eliminat ja que no es mostra el marge de benefici
</script>

</body>
</html>

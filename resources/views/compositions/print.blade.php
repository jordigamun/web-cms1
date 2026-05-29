<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imprimir Composició - {{ $composition->name }}</title>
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
        
        td {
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
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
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
        
        .recipe-block {
            margin-bottom: 40px;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

<div class="print-container">
    <div class="no-print">
        <h4 class="mb-3">Eines d'Impressió - Composició: {{ $composition->name }}</h4>
        <div class="d-flex justify-content-center align-items-center mb-3">
            <span class="mr-3">Multiplicar totes les receptes per:</span>
            <button class="btn btn-outline-danger btn-sm" id="btn-minus-all"><i class="fas fa-minus"></i></button>
            <input type="number" id="multiplier-input-all" value="1" class="form-control text-center mx-2 font-weight-bold" style="width: 80px;" min="0.1" step="0.1">
            <button class="btn btn-outline-success btn-sm" id="btn-plus-all"><i class="fas fa-plus"></i></button>
        </div>
        <div>
            <div class="custom-control custom-switch d-inline-block mr-4">
                <input type="checkbox" class="custom-control-input" id="togglePhotos" checked>
                <label class="custom-control-label" for="togglePhotos">Mostrar Fotografies dels Passos</label>
            </div>
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Imprimir Ara</button>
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
                                <h5 class="mb-0 font-weight-bold text-uppercase" style="font-size: 1.1rem; line-height: 1.4;">FITXA TÈCNICA<br>D'ELABORACIÓ</h5>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </thead>
        <tbody style="display: table-row-group; border: none;">
            <tr>
                <td style="border: none; padding: 0;">
                    @foreach($composition->recipes as $index => $recipe)
                        <div class="recipe-block recipe-wrapper" data-base-portions="{{ $recipe->portions }}">
                            <!-- Info Block -->
                            <table>
                                <tr>
                                    <td class="bg-gray font-weight-bold" style="width: 20%;">Nom Elaboració</td>
                                    <td style="width: 50%;">{{ $recipe->title }}</td>
                                    <td class="bg-gray font-weight-bold" style="width: 15%;">Racions</td>
                                    <td style="width: 15%; text-align: center;"><span class="display-portions font-weight-bold">{{ $recipe->portions }}</span></td>
                                </tr>
                                <tr>
                                    <td class="bg-gray font-weight-bold">Categoria</td>
                                    <td colspan="3">{{ $recipe->category }}</td>
                                </tr>
                                <tr>
                                    <td class="bg-gray font-weight-bold">Utensilis</td>
                                    <td colspan="3"></td>
                                </tr>
                                @php
                                    $techLabels = [
                                        'Mousses, Bavaroises i Semifreds' => ['base_temp' => 'Temp. Base (ºC)', 'work_temp' => 'Temp. Treball (ºC)', 'freezing_time' => 'Abatiment (Hores)', 'service_temp' => 'Temp. Servei (ºC)'],
                                        'Pa, Brioixeria i Masses Fermentades' => ['knead_slow' => 'Amassat Lenta (min)', 'knead_fast' => 'Amassat Ràpida (min)', 'dough_temp' => 'Temp. Massa (ºC)', 'bulk_fermentation' => 'Repòs bloc (Hores)', 'proofer_temp' => 'Estufa Temp (ºC)', 'proofer_humidity' => 'Estufa Humitat (%)', 'final_fermentation' => 'Ferm. Final (Hores)', 'steam_seconds' => 'Vapor (segons)'],
                                        'Cremes, Farcits i Ganaches' => ['pasteurization_temp' => 'Temp. Cocció (ºC)', 'resting_time' => 'Repòs (Hores)', 'emulsion' => 'Emulsió'],
                                        'Bescuits, Pà de Pessic i Masses Fornejades' => ['oven_vent' => 'Tir del Forn', 'demolding_temp' => 'Desemmotllat'],
                                        'Pasta de té' => ['oven_vent' => 'Tir del Forn', 'demolding_temp' => 'Desemmotllat'],
                                        'Glasejats i Banys' => ['bathing_temp' => 'Temp. d\'ús (ºC)', 'piece_temp' => 'Temp. peça (ºC)', 'glaze_rest' => 'Repòs nevera (Hores)'],
                                        'Xocolateria i Bombons' => ['t1' => 'Fusió (T1 ºC)', 't2' => 'Descens (T2 ºC)', 't3' => 'Treball (T3 ºC)', 'room_temp' => 'Temp Amb. (ºC)', 'room_humidity' => 'Humitat Amb. (%)'],
                                        'Sucre bullit, Caramels i Confitures' => ['sugar_temp' => 'Temp. Sucre (ºC)', 'brix' => 'Graus Brix', 'baume' => 'Graus Baume']
                                    ];
                                    
                                    $allowedParams = $techLabels[$recipe->category] ?? [];
                                    $techParams = [];

                                    if (!empty($recipe->cook_time)) {
                                        $techParams[] = "<strong>Temps cocció:</strong> " . $recipe->cook_time . ' min';
                                    }
                                    if (!empty($recipe->oven_temp)) {
                                        $techParams[] = "<strong>Temp. forn:</strong> " . $recipe->oven_temp . ' ºC';
                                    }

                                    if (!empty($recipe->technical_params)) {
                                        foreach($recipe->technical_params as $k => $v) {
                                            if ($v !== null && $v !== '' && isset($allowedParams[$k])) {
                                                $techParams[] = "<strong>" . $allowedParams[$k] . ":</strong> " . $v;
                                            }
                                        }
                                    }
                                    $chunks = array_chunk($techParams, 4);
                                @endphp
                                
                                @if(!empty($chunks))
                                <tr>
                                    <td colspan="4" style="padding: 0;">
                                        <table style="width: 100%; border: none; margin: 0; table-layout: fixed;">
                                            @foreach($chunks as $chunk)
                                            <tr>
                                                @foreach($chunk as $idx => $paramHtml)
                                                <td style="border-top: none; border-left: none; border-right: {{ $idx == 3 ? 'none' : '1px solid #000' }}; border-bottom: {{ $loop->parent->last ? 'none' : '1px solid #000' }}; padding: 6px; font-size: 0.85em; text-align: center; width: 25%;">
                                                    {!! $paramHtml !!}
                                                </td>
                                                @endforeach
                                                @for($i = count($chunk); $i < 4; $i++)
                                                <td style="border-top: none; border-left: none; border-right: {{ $i == 3 ? 'none' : '1px solid #000' }}; border-bottom: {{ $loop->last ? 'none' : '1px solid #000' }}; width: 25%;"></td>
                                                @endfor
                                            </tr>
                                            @endforeach
                                        </table>
                                    </td>
                                </tr>
                                @endif
                            </table>

                            <!-- Main Content Block -->
                            <!-- Main Content Block -->
                            @php
                                $groupedIngredients = [];
                                foreach($recipe->ingredients as $in) {
                                    $sub = $in->pivot->sub_elaboration ?: 'Principal';
                                    $groupedIngredients[$sub][] = $in;
                                }
                                
                                $groupedSteps = [];
                                foreach($recipe->steps as $step) {
                                    $sub = $step->sub_elaboration ?: 'Principal';
                                    $groupedSteps[$sub][] = $step;
                                }
                                
                                $allSubs = array_unique(array_merge(array_keys($groupedIngredients), array_keys($groupedSteps)));
                            @endphp

                            @foreach($allSubs as $sub)
                                @if($sub !== 'Principal' || count($allSubs) > 1)
                                    <table style="width: 100%; margin-top: 15px; border-bottom: 2px solid black;">
                                        <tr>
                                            <td style="padding: 5px 10px; font-weight: bold; font-size: 1.1em; text-transform: uppercase;">
                                                SUB-ELABORACIÓ: {{ $sub === 'Principal' ? 'BASE' : $sub }}
                                            </td>
                                        </tr>
                                    </table>
                                @endif
                                <table style="border: 1px solid black; width: 100%; border-top: {{ ($sub !== 'Principal' || count($allSubs) > 1) ? 'none' : '1px solid black' }};">
                                    @if($loop->first)
                                    <tr>
                                        <td style="width: 35%;"></td>
                                        <td class="bg-gray font-weight-bold" style="width: 20%; border-left: 1px solid black;">NOM RECEPTA</td>
                                        <td class="bg-gray font-weight-bold" style="width: 45%;">{{ $recipe->title }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td class="bg-gray font-weight-bold text-uppercase" style="width: 35%;">INGREDIENTS</td>
                                        <td colspan="2" class="bg-gray font-weight-bold text-uppercase" style="width: 65%; border-left: 1px solid black;">ELABORACIÓ</td>
                                    </tr>
                                    <tr>
                                        <td style="vertical-align: top; padding: 0;">
                                            <table style="width: 100%; border: none; margin: 0;">
                                                @foreach($groupedIngredients[$sub] ?? [] as $in)
                                                <tr>
                                                    <td style="border: none; border-bottom: {{ $loop->last ? 'none' : '1px solid black' }}; padding: 10px;">
                                                        <span class="ing-qty" data-base-qty="{{ $in->pivot->quantity }}">{{ rtrim(rtrim(number_format($in->pivot->quantity, 3), '0'), '.') }}</span> 
                                                        {{ $in->pivot->unit }} 
                                                        {{ $in->name }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </table>
                                        </td>
                                        <td colspan="2" style="vertical-align: top; padding: 15px; border-left: 1px solid black;">
                                            @foreach($groupedSteps[$sub] ?? [] as $step)
                                                <p style="margin-bottom: 10px; text-align: justify;">{!! nl2br(e($step->description)) !!}</p>
                                                @if($step->photo)
                                                    <div class="photo-wrapper" style="text-align: center; margin-bottom: 15px;">
                                                        <img src="{{ asset('storage/' . $step->photo) }}" class="step-img" style="max-height: 200px; max-width: 100%; border: 1px solid #ccc;">
                                                    </div>
                                                @endif
                                            @endforeach
                                            
                                            @if($loop->last)
                                                @if($recipe->oven_temp || $recipe->cook_time)
                                                    <p style="margin-top: 20px; text-align: justify;">
                                                        La temperatura del forn és de {{ $recipe->oven_temp ?? '---' }}ºC durant {{ $recipe->cook_time ?? '---' }} min, introduir al forn i anar controlant.
                                                    </p>
                                                @endif
                                                
                                                @if($recipe->shelf_life)
                                                    <p style="margin-top: 10px; text-align: justify;"><strong>Caducitat:</strong> {{ $recipe->shelf_life }}</p>
                                                @endif
                                                
                                                @if(!empty($recipe->allergens))
                                                    <p style="margin-top: 10px; text-align: justify; color: #d9534f;"><strong>Al·lèrgens:</strong> {{ implode(', ', $recipe->allergens) }}</p>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            @endforeach
                        </div>
                    @endforeach
                </td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    // Multiply logic for multiple recipes
    const inputAll = document.getElementById('multiplier-input-all');
    const recipes = document.querySelectorAll('.recipe-wrapper');

    function updateAllQuantities() {
        let globalMultiplier = parseFloat(inputAll.value);
        if(isNaN(globalMultiplier) || globalMultiplier <= 0) { 
            globalMultiplier = 1; 
            inputAll.value = 1; 
        }

        recipes.forEach(recipeBox => {
            const basePortions = parseFloat(recipeBox.dataset.basePortions);
            const displayPortions = recipeBox.querySelector('.display-portions');
            
            // Recalculate portions for this specific recipe
            let newPortions = basePortions * globalMultiplier;
            
            // Format for display
            let formattedPortions = newPortions % 1 === 0 ? newPortions : newPortions.toFixed(1);
            if(displayPortions) displayPortions.innerText = formattedPortions;

            // Recalculate all ingredients for this specific recipe
            const qtyElements = recipeBox.querySelectorAll('.ing-qty');
            qtyElements.forEach(el => {
                let baseQty = parseFloat(el.dataset.baseQty);
                let newQty = baseQty * globalMultiplier;
                
                let formatted = newQty.toFixed(3);
                formatted = formatted.replace(new RegExp('0+$'), '');
                formatted = formatted.replace(new RegExp('\\.$'), '');
                
                el.innerText = formatted;
            });
        });
    }

    document.getElementById('btn-plus-all').addEventListener('click', () => {
        let current = parseFloat(inputAll.value) || 1;
        inputAll.value = current < 1 ? (current + 0.1).toFixed(1) : current + 1;
        updateAllQuantities();
    });

    document.getElementById('btn-minus-all').addEventListener('click', () => {
        let current = parseFloat(inputAll.value) || 1;
        if(current > 1) {
            inputAll.value = current - 1;
        } else if (current > 0.1) {
            inputAll.value = (current - 0.1).toFixed(1);
        }
        updateAllQuantities();
    });

    inputAll.addEventListener('change', updateAllQuantities);

    // Toggle Fotos
    document.getElementById('togglePhotos').addEventListener('change', function() {
        const wrappers = document.querySelectorAll('.photo-wrapper');
        wrappers.forEach(w => w.style.display = this.checked ? 'block' : 'none');
    });
</script>

</body>
</html>

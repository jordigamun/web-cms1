@extends('adminlte::page')

@section('title', $recipe->title)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>{{ $recipe->title }}</h1>
        <div>
            @can('manage-recipes-ingredients')
            <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Editar</a>
            @endcan
            <a href="{{ route('recipes.escandall', $recipe) }}" target="_blank" class="btn btn-success"><i class="fas fa-file-invoice-dollar"></i> Scandall PDF</a>
            <a href="{{ route('recipes.print', $recipe) }}" target="_blank" class="btn btn-dark"><i class="fas fa-file-pdf"></i> Generar PDF</a>
            <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Tornar</a>
        </div>
    </div>
@stop

@section('content')
<div class="row">
    <!-- INFO BÀSICA -->
    <div class="col-md-4">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle"></i> Detalls Bàsics</h3>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Categoria</b> <a class="float-right text-muted">{{ $recipe->category }}</a>
                    </li>
                    @if($recipe->prep_time)
                    <li class="list-group-item">
                        <b>Preparació</b> <a class="float-right">{{ $recipe->prep_time }} min</a>
                    </li>
                    @endif
                    @if($recipe->cook_time)
                    <li class="list-group-item">
                        <b>Cocció</b> <a class="float-right">{{ $recipe->cook_time }} min</a>
                    </li>
                    @endif
                    @if($recipe->oven_temp)
                    <li class="list-group-item">
                        <b>Temperatura Forn</b> <a class="float-right">{{ $recipe->oven_temp }} ºC</a>
                    </li>
                    @endif
                    <li class="list-group-item">
                        <b>Dificultat</b> <a class="float-right badge @if($recipe->difficulty == 'Bàsic') badge-info @elseif($recipe->difficulty == 'Mitja') badge-warning @else badge-danger @endif">{{ $recipe->difficulty }}</a>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <b>Racions</b> 
                        <div class="d-flex align-items-center">
                            <input type="number" id="dynamic-portions" class="form-control form-control-sm text-center mr-2" style="width: 70px; font-weight: bold;" value="{{ $recipe->portions }}" data-base="{{ $recipe->portions }}" min="1" step="1"> unitats
                        </div>
                    </li>
                    @if($recipe->shelf_life)
                    <li class="list-group-item">
                        <b>Caducitat</b> <a class="float-right">{{ $recipe->shelf_life }}</a>
                    </li>
                    @endif
                    @if(!empty($recipe->allergens))
                    <li class="list-group-item">
                        <b>Al·lèrgens</b>
                        <div class="mt-1">
                            @foreach($recipe->allergens as $alg)
                                <span class="badge badge-danger">{{ $alg }}</span>
                            @endforeach
                        </div>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        @if(!empty($recipe->technical_params))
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
            $hasValidParams = false;
            foreach($recipe->technical_params as $key => $val) {
                if ($val !== null && $val !== '' && isset($allowedParams[$key])) {
                    $hasValidParams = true;
                    break;
                }
            }
        @endphp
        
        @if($hasValidParams)
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-cogs"></i> Paràmetres Tècnics</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-striped">
                    <tbody>
                        @foreach($recipe->technical_params as $key => $val)
                            @if($val !== null && $val !== '' && isset($allowedParams[$key]))
                                <tr>
                                    <td class="text-muted">{{ $allowedParams[$key] }}</td>
                                    <td class="font-weight-bold text-right">{{ $val }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
        @endif

        <!-- QUADRE CALC ESCANDALL -->
        <div class="card bg-success text-white">
            <div class="card-header">
                <h3 class="card-title text-bold"><i class="fas fa-calculator"></i> Escandall</h3>
            </div>
            <div class="card-body text-center">
                <h5 class="mb-0">COST TOTAL RECEPTA</h5>
                <h2 class="display-4 text-bold" id="show-total-cost" data-cost="{{ $recipe->escandall_cost }}">{{ number_format($recipe->escandall_cost, 2) }} €</h2>
                <hr style="border-color: rgba(255,255,255,0.5)">
                <h6 class="mb-0">COST PER RACIÓ / UNITAT</h6>
                <h3 id="show-portion-cost" data-portions="{{ $recipe->portions }}">{{ number_format($recipe->escandall_cost / $recipe->portions, 2) }} €</h3>
                
                <hr style="border-color: rgba(255,255,255,0.5)">
                <div class="form-group mb-2">
                    <label for="show-profit-margin">Marge de benefici desitjat (%)</label>
                    <input type="number" id="show-profit-margin" class="form-control text-center mx-auto text-dark" style="width: 120px; font-size: 1.2rem; font-weight: bold;" value="0" min="0">
                    <small class="text-white-50">S'aplicarà com a increment sobre el cost</small>
                </div>
                
                <div class="mt-3 p-3 rounded" style="background-color: rgba(0,0,0,0.2);">
                    <h5 class="mb-0">PVP SUGGERIT (TOTAL)</h5>
                    <h2 class="display-5 text-bold text-warning" id="show-pvp-total">{{ number_format($recipe->escandall_cost, 2) }} €</h2>
                    <h6 class="mb-0 mt-2">PVP PER RACIÓ / UNITAT</h6>
                    <h3 class="text-warning font-weight-bold" id="show-pvp-portion">{{ number_format($recipe->escandall_cost / $recipe->portions, 2) }} €</h3>
                </div>
            </div>
        </div>
    </div>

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

    <div class="col-md-8">
        @foreach($allSubs as $sub)
            @if($sub !== 'Principal' || count($allSubs) > 1)
                <h4 class="mt-4 mb-3 text-uppercase text-primary border-bottom border-primary pb-2">
                    <i class="fas fa-layer-group"></i> {{ $sub === 'Principal' ? 'BASE' : $sub }}
                </h4>
            @endif

            <div class="card card-outline card-success mb-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list"></i> Ingredients {{ $sub !== 'Principal' ? "($sub)" : '' }}</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Ingredient</th>
                                <th>Quantitat</th>
                                <th>Cost Unitari Base</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($groupedIngredients[$sub] ?? [] as $ing)
                            <tr>
                                <td>{{ $ing->name }}</td>
                                <td><strong class="ing-qty" data-base-qty="{{ $ing->pivot->quantity }}">{{ rtrim(rtrim(number_format($ing->pivot->quantity, 3), '0'), '.') }}</strong> <strong>{{ $ing->pivot->unit }}</strong></td>
                                <td class="text-muted"><small>{{ number_format($ing->price, 2) }} € / {{ $ing->measure_unit }}</small></td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted">Cap ingredient per a aquesta sub-elaboració</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-outline card-info mb-4">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-tasks"></i> Passos d'Elaboració {{ $sub !== 'Principal' ? "($sub)" : '' }}</h3>
                </div>
                <div class="card-body">
                    @if(!empty($groupedSteps[$sub]))
                        <div class="timeline mb-0">
                            @foreach($groupedSteps[$sub] as $step)
                                <div>
                                    <i class="fas fa-chevron-right bg-blue"></i>
                                    <div class="timeline-item">
                                        <h3 class="timeline-header font-weight-bold">Pas {{ $loop->iteration }}</h3>
                                        <div class="timeline-body">
                                            <div class="row">
                                                <div class="col-md-{{ $step->photo ? '8' : '12' }}">
                                                    {!! nl2br(e($step->description)) !!}
                                                </div>
                                                @if($step->photo)
                                                <div class="col-md-4">
                                                    <img src="{{ asset('storage/' . $step->photo) }}" class="img-fluid rounded border">
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div><i class="fas fa-check bg-success"></i></div>
                        </div>
                    @else
                        <p class="text-muted mb-0">Cap pas per a aquesta sub-elaboració.</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const marginInput = document.getElementById('show-profit-margin');
        const pvpTotalEl = document.getElementById('show-pvp-total');
        const pvpPortionEl = document.getElementById('show-pvp-portion');
        const costTotalEl = document.getElementById('show-total-cost');
        const portionCostEl = document.getElementById('show-portion-cost');
        
        const dynamicPortions = document.getElementById('dynamic-portions');
        const ingQtyEls = document.querySelectorAll('.ing-qty');
        
        if (marginInput && costTotalEl && portionCostEl) {
            const baseCostTotal = parseFloat(costTotalEl.dataset.cost) || 0;
            const basePortions = dynamicPortions ? (parseFloat(dynamicPortions.dataset.base) || 1) : 1;
            const recipeId = "{{ $recipe->id }}";
            const storageKey = 'recipe_margin_' + recipeId;

            // Load saved value from localStorage
            const savedMargin = localStorage.getItem(storageKey);
            if (savedMargin !== null) {
                marginInput.value = savedMargin;
            }

            function calculatePVP() {
                let margin = parseFloat(marginInput.value) || 0;
                
                // Save value to localStorage
                localStorage.setItem(storageKey, marginInput.value);

                let currentPortions = dynamicPortions ? (parseFloat(dynamicPortions.value) || 1) : 1;
                
                if (currentPortions <= 0) currentPortions = 1; // prevé divisions per zero

                let ratio = currentPortions / basePortions;
                
                // Actualitzar quantitats d'ingredients visuals
                ingQtyEls.forEach(el => {
                    let baseQty = parseFloat(el.dataset.baseQty);
                    let newQty = baseQty * ratio;
                    let formatted = newQty.toFixed(3);
                    formatted = formatted.replace(new RegExp('0+$'), '');
                    formatted = formatted.replace(new RegExp('\\.$'), '');
                    el.innerText = formatted;
                });

                // Calculem el nou cost total de la recepta segons la proporció de racions
                let newCostTotal = baseCostTotal * ratio;
                costTotalEl.innerText = newCostTotal.toFixed(2) + ' €';

                // Calculem el PVP com Cost + (Cost * Marge / 100)
                let pvpTotal = newCostTotal * (1 + (margin / 100));
                let pvpPortion = pvpTotal / currentPortions;
                
                pvpTotalEl.innerText = pvpTotal.toFixed(2) + ' €';
                pvpPortionEl.innerText = pvpPortion.toFixed(2) + ' €';
            }

            marginInput.addEventListener('input', calculatePVP);
            marginInput.addEventListener('change', calculatePVP);
            
            if (dynamicPortions) {
                dynamicPortions.addEventListener('input', calculatePVP);
                dynamicPortions.addEventListener('change', calculatePVP);
            }

            // Initial calculation
            calculatePVP();
        }
    });
</script>
@stop

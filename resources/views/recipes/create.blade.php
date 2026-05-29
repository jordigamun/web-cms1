@extends('adminlte::page')

@section('title', isset($recipe) ? 'Editar Recepta' : 'Crear Nova Recepta')

@section('content_header')
    <h1>{{ isset($recipe) ? 'Editar Recepta: '.$recipe->title : 'Crear Nova Recepta i Escandall' }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form id="recipe-form" action="{{ isset($recipe) ? route('recipes.update', $recipe) : route('recipes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($recipe)) @method('PUT') @endif
            
            <h4 class="mb-3 text-primary">Informació General</h4>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Títol de la Recepta</label>
                    <input type="text" name="title" class="form-control" required value="{{ old('title', $recipe->title ?? '') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Categoria</label>
                    <select name="category" id="recipe_category" class="form-control" required>
                        @php
                            $cats = [
                                'Primer Plat',
                                'Segon Plat',
                                'Receptes Bases',
                                'Arrossos',
                                'Mousses, Bavaroises i Semifreds',
                                'Pa, Brioixeria i Masses Fermentades',
                                'Cremes, Farcits i Ganaches',
                                'Bescuits, Pà de Pessic i Masses Fornejades',
                                'Pasta de té',
                                'Glasejats i Banys',
                                'Xocolateria i Bombons',
                                'Sucre bullit, Caramels i Confitures'
                            ];
                            $selectedCat = old('category', $recipe->category ?? 'Primer Plat');
                        @endphp
                        @foreach($cats as $cat)
                            <option value="{{ $cat }}" {{ $selectedCat == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group" id="family-container">
                    <label>Família</label>
                    <select name="family" id="recipe_family" class="form-control">
                        <!-- Omplert dinàmicament per JS -->
                    </select>
                </div>
                
                <div class="col-md-2 form-group universal-field">
                    <label>Racions Base</label>
                    <input type="number" min="1" step="1" id="recipe-portions" name="portions" class="form-control" required value="{{ old('portions', $recipe->portions ?? '1') }}">
                </div>
                <div class="col-md-3 form-group universal-field">
                    <label>Temps Conservació / Caducitat</label>
                    <input type="text" name="shelf_life" class="form-control" placeholder="Ex: 3 dies a +4ºC" value="{{ old('shelf_life', $recipe->shelf_life ?? '') }}">
                </div>
                <div class="col-md-2 form-group universal-field">
                    <label>Dificultat</label>
                    <select name="difficulty" class="form-control">
                        @foreach(['Bàsic', 'Mitja', 'Avançat'] as $dif)
                            <option value="{{ $dif }}" {{ (old('difficulty', $recipe->difficulty ?? 'Mitja') == $dif) ? 'selected' : '' }}>{{ $dif }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 form-group time-field">
                    <label>Prep. (min)</label>
                    <input type="number" name="prep_time" class="form-control" value="{{ old('prep_time', $recipe->prep_time ?? '') }}">
                </div>
                <div class="col-md-3 form-group cook-field">
                    <label>Cocció (min)</label>
                    <input type="number" name="cook_time" class="form-control" value="{{ old('cook_time', $recipe->cook_time ?? '') }}">
                </div>
                <div class="col-md-3 form-group cook-field">
                    <label>Forn (ºC)</label>
                    <input type="number" name="oven_temp" class="form-control" value="{{ old('oven_temp', $recipe->oven_temp ?? '') }}">
                </div>
            </div>

            <div class="form-group universal-field mt-2">
                <label>Al·lèrgens (Marca els que contingui)</label>
                <div class="row px-3">
                    @php
                        $allAllergens = ['Gluten', 'Crustacis', 'Ous', 'Peix', 'Cacauets', 'Soja', 'Làctics', 'Fruits de pela', 'Api', 'Mostassa', 'Sèsam', 'Sulfits', 'Tramussos', 'Mol·luscs'];
                        $selectedAllergens = old('allergens', $recipe->allergens ?? []);
                    @endphp
                    @foreach($allAllergens as $alg)
                        <div class="custom-control custom-checkbox col-md-2 mb-1">
                            <input class="custom-control-input" type="checkbox" name="allergens[]" id="alg_{{ $alg }}" value="{{ $alg }}"
                                   {{ in_array($alg, $selectedAllergens) ? 'checked' : '' }}>
                            <label class="custom-control-label" style="font-weight: normal;" for="alg_{{ $alg }}">
                                {{ $alg }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <hr>
            
            <h4 class="mb-3 text-info">Paràmetres Tècnics Específics</h4>
            @php
                $tp = old('technical_params', $recipe->technical_params ?? []);
            @endphp
            
            <!-- 1. Mousses -->
            <div id="tech-mousses" class="tech-block row d-none">
                <div class="col-md-3 form-group"><label>Temp. Base (ºC)</label><input type="number" step="0.1" name="technical_params[base_temp]" class="form-control" value="{{ $tp['base_temp'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Temp. Treball/Emmotllat (ºC)</label><input type="number" step="0.1" name="technical_params[work_temp]" class="form-control" value="{{ $tp['work_temp'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Temps d'Abatiment (Hores)</label><input type="number" step="0.1" name="technical_params[freezing_time]" class="form-control" value="{{ $tp['freezing_time'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Temp. Servei/Vitrina (ºC)</label><input type="number" step="0.1" name="technical_params[service_temp]" class="form-control" value="{{ $tp['service_temp'] ?? '' }}"></div>
            </div>
            
            <!-- 2. Pa, Brioixeria -->
            <div id="tech-pa" class="tech-block row d-none">
                <div class="col-md-3 form-group"><label>Amassat Lenta (min)</label><input type="number" name="technical_params[knead_slow]" class="form-control" value="{{ $tp['knead_slow'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Amassat Ràpida (min)</label><input type="number" name="technical_params[knead_fast]" class="form-control" value="{{ $tp['knead_fast'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Temp. Final Massa (ºC)</label><input type="number" step="0.1" name="technical_params[dough_temp]" class="form-control" value="{{ $tp['dough_temp'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Repòs en bloc (Hores)</label><input type="number" step="0.1" name="technical_params[bulk_fermentation]" class="form-control" value="{{ $tp['bulk_fermentation'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Estufa Temp (ºC)</label><input type="number" step="0.1" name="technical_params[proofer_temp]" class="form-control" value="{{ $tp['proofer_temp'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Estufa Humitat (%)</label><input type="number" step="0.1" name="technical_params[proofer_humidity]" class="form-control" value="{{ $tp['proofer_humidity'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Fermentació Final (Hores)</label><input type="number" step="0.1" name="technical_params[final_fermentation]" class="form-control" value="{{ $tp['final_fermentation'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Vapor (segons)</label><input type="number" name="technical_params[steam_seconds]" class="form-control" value="{{ $tp['steam_seconds'] ?? '' }}"></div>
            </div>

            <!-- 3. Cremes -->
            <div id="tech-cremes" class="tech-block row d-none">
                <div class="col-md-4 form-group"><label>Temp. Cocció/Pasteurització (ºC)</label><input type="number" step="0.1" name="technical_params[pasteurization_temp]" class="form-control" value="{{ $tp['pasteurization_temp'] ?? '' }}"></div>
                <div class="col-md-4 form-group"><label>Repòs/Cristal·lització (Hores)</label><input type="number" step="0.1" name="technical_params[resting_time]" class="form-control" value="{{ $tp['resting_time'] ?? '' }}"></div>
                <div class="col-md-4 form-group">
                    <label>Emulsió (Turmix)</label>
                    <select name="technical_params[emulsion]" class="form-control">
                        <option value="No" {{ ($tp['emulsion'] ?? '') == 'No' ? 'selected' : '' }}>No</option>
                        <option value="Sí" {{ ($tp['emulsion'] ?? '') == 'Sí' ? 'selected' : '' }}>Sí</option>
                    </select>
                </div>
            </div>

            <!-- 4. Bescuits -->
            <div id="tech-bescuits" class="tech-block row d-none">
                <div class="col-md-4 form-group">
                    <label>Tir del Forn (Vàlvula)</label>
                    <select name="technical_params[oven_vent]" class="form-control">
                        <option value="Tancat" {{ ($tp['oven_vent'] ?? 'Tancat') == 'Tancat' ? 'selected' : '' }}>Tancat</option>
                        <option value="Obert" {{ ($tp['oven_vent'] ?? '') == 'Obert' ? 'selected' : '' }}>Obert</option>
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label>Temperatura de Desemmotllat</label>
                    <select name="technical_params[demolding_temp]" class="form-control">
                        <option value="Calent" {{ ($tp['demolding_temp'] ?? '') == 'Calent' ? 'selected' : '' }}>En Calent</option>
                        <option value="Tebi" {{ ($tp['demolding_temp'] ?? 'Tebi') == 'Tebi' ? 'selected' : '' }}>Tebi</option>
                        <option value="Fred" {{ ($tp['demolding_temp'] ?? '') == 'Fred' ? 'selected' : '' }}>En Fred</option>
                    </select>
                </div>
            </div>

            <!-- 5. Glasejats -->
            <div id="tech-glasejats" class="tech-block row d-none">
                <div class="col-md-4 form-group"><label>Temperatura d'ús/banyat (ºC)</label><input type="number" step="0.1" name="technical_params[bathing_temp]" class="form-control" value="{{ $tp['bathing_temp'] ?? '' }}"></div>
                <div class="col-md-4 form-group"><label>Temperatura peça a banyar (ºC)</label><input type="number" step="0.1" name="technical_params[piece_temp]" class="form-control" value="{{ $tp['piece_temp'] ?? '' }}"></div>
                <div class="col-md-4 form-group"><label>Repòs base a nevera (Hores)</label><input type="number" step="0.1" name="technical_params[glaze_rest]" class="form-control" value="{{ $tp['glaze_rest'] ?? '' }}"></div>
            </div>

            <!-- 6. Xocolateria -->
            <div id="tech-xoco" class="tech-block row d-none">
                <div class="col-md-3 form-group"><label>Fusió (T1 ºC)</label><input type="number" step="0.1" name="technical_params[t1]" class="form-control" value="{{ $tp['t1'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Descens (T2 ºC)</label><input type="number" step="0.1" name="technical_params[t2]" class="form-control" value="{{ $tp['t2'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Treball (T3 ºC)</label><input type="number" step="0.1" name="technical_params[t3]" class="form-control" value="{{ $tp['t3'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Temp Ambiental (ºC)</label><input type="number" step="0.1" name="technical_params[room_temp]" class="form-control" value="{{ $tp['room_temp'] ?? '' }}"></div>
                <div class="col-md-3 form-group"><label>Humitat Ambiental (%)</label><input type="number" step="0.1" name="technical_params[room_humidity]" class="form-control" value="{{ $tp['room_humidity'] ?? '' }}"></div>
            </div>

            <!-- 7. Sucre bullit -->
            <div id="tech-sucre" class="tech-block row d-none">
                <div class="col-md-4 form-group"><label>Temperatura Final Sucre (ºC)</label><input type="number" step="0.1" name="technical_params[sugar_temp]" class="form-control" value="{{ $tp['sugar_temp'] ?? '' }}"></div>
                <div class="col-md-4 form-group"><label>Graus Brix (Opcional)</label><input type="number" step="0.1" name="technical_params[brix]" class="form-control" value="{{ $tp['brix'] ?? '' }}"></div>
                <div class="col-md-4 form-group"><label>Graus Baume (Opcional)</label><input type="number" step="0.1" name="technical_params[baume]" class="form-control" value="{{ $tp['baume'] ?? '' }}"></div>
            </div>

            <hr>
            
            <h4 class="mb-3 text-primary">Escandall d'Ingredients</h4>
            <table class="table table-sm" id="ingredients-table">
                <thead>
                    <tr>
                        <th style="width: 30px;"></th>
                        <th>Ingredient Basi</th>
                        <th>Quantitat</th>
                        <th>Unitat a la Recepta</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="ingredients-container">
                    @if(isset($recipe) && $recipe->ingredients->count() > 0)
                        @php $currentSubElab = null; @endphp
                        @foreach($recipe->ingredients as $index => $ing)
                            @if($ing->pivot->sub_elaboration !== $currentSubElab)
                                @php $currentSubElab = $ing->pivot->sub_elaboration; @endphp
                                @if($currentSubElab)
                                <tr class="sub-elaboration-header bg-light">
                                    <td class="align-middle text-center"><i class="fas fa-arrows-alt text-muted drag-handle" style="cursor: grab;"></i></td>
                                    <td colspan="3"><input type="text" class="form-control sub-elab-name font-weight-bold text-primary" value="{{ $currentSubElab }}"></td>
                                    <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
                                </tr>
                                @endif
                            @endif
                            <tr class="ingredient-row">
                                <td class="align-middle text-center">
                                    <input type="hidden" name="ingredients[{{ $index }}][sub_elaboration]" class="sub-elab-input" value="{{ $currentSubElab }}">
                                    <i class="fas fa-arrows-alt text-muted drag-handle" style="cursor: grab;"></i>
                                </td>
                                <td>
                                    <select name="ingredients[{{ $index }}][ingredient_id]" class="form-control ingredient-select">
                                        <option value="" data-price="0" data-measure="">-- Selecciona --</option>
                                        @foreach($availableIngredients as $ai)
                                            <option value="{{ $ai->id }}" data-price="{{ $ai->price }}" data-measure="{{ $ai->measure_unit }}" {{ $ai->id == $ing->id ? 'selected' : '' }}>{{ $ai->name }} ({{$ai->price}}€/{{$ai->measure_unit}})</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" step="0.001" name="ingredients[{{ $index }}][quantity]" class="form-control ingredient-qty" value="{{ $ing->pivot->quantity }}">
                                </td>
                                <td>
                                    <select name="ingredients[{{ $index }}][unit]" class="form-control ingredient-unit">
                                        @foreach(['kg', 'gr', 'Litre', 'ml', 'uni', 'c/S'] as $u)
                                            <option value="{{ $u }}" {{ $ing->pivot->unit == $u ? 'selected' : '' }}>{{ $u }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            <button type="button" class="btn btn-outline-success btn-sm mb-4" id="add-ingredient"><i class="fas fa-plus"></i> Afegir fila d'ingredient</button>
            <button type="button" class="btn btn-outline-warning btn-sm mb-4 ml-2" id="add-sub-elab-ing"><i class="fas fa-layer-group"></i> Afegir Títol Sub-elaboració</button>

            <hr>

            <h4 class="mb-3 text-primary">Elaboració i Passos</h4>
            <div id="steps-container">
                @if(isset($recipe) && $recipe->steps->count() > 0)
                    @php $currentSubElabStep = null; @endphp
                    @foreach($recipe->steps as $index => $step)
                        @if($step->sub_elaboration !== $currentSubElabStep)
                            @php $currentSubElabStep = $step->sub_elaboration; @endphp
                            @if($currentSubElabStep)
                            <div class="sub-elaboration-step-header bg-info text-white p-2 mb-3 rounded d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-arrows-alt mr-2 drag-handle" style="cursor: grab;"></i>
                                </div>
                                <input type="text" class="form-control sub-elab-step-name w-75 font-weight-bold" value="{{ $currentSubElabStep }}">
                                <button type="button" class="btn btn-danger btn-sm remove-step-header"><i class="fas fa-trash"></i></button>
                            </div>
                            @endif
                        @endif
                        <div class="card bg-light step-row mb-3">
                            <div class="card-body">
                                <input type="hidden" name="steps[{{ $index }}][id]" value="{{ $step->id }}">
                                <input type="hidden" name="steps[{{ $index }}][sub_elaboration]" class="sub-elab-step-input" value="{{ $currentSubElabStep }}">
                                <div class="row">
                                    <div class="col-md-1 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-arrows-alt text-muted drag-handle fa-2x" style="cursor: grab;"></i>
                                    </div>
                                    <div class="col-md-7">
                                        <label>Descripció del Pas</label>
                                        <textarea name="steps[{{ $index }}][description]" class="form-control" rows="3">{{ $step->description }}</textarea>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Fotografia (Opcional)</label>
                                        @if($step->photo)
                                            <div class="mb-2"><img src="{{ asset('storage/' . $step->photo) }}" height="50"></div>
                                        @endif
                                        <input type="file" name="steps[{{ $index }}][photo]" class="form-control-file">
                                    </div>
                                    <div class="col-md-1 d-flex align-items-center">
                                        <button type="button" class="btn btn-danger btn-sm remove-step"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" class="btn btn-outline-info btn-sm mb-4" id="add-step"><i class="fas fa-plus"></i> Afegir pas d'elaboració</button>
            <button type="button" class="btn btn-outline-warning btn-sm mb-4 ml-2" id="add-sub-elab-step"><i class="fas fa-layer-group"></i> Afegir Títol Sub-elaboració</button>

            <!-- CALCULADORA EN VIU -->
            <div class="card bg-success text-white mt-4">
                <div class="card-header">
                    <h3 class="card-title text-bold"><i class="fas fa-calculator"></i> Resum Escandall (Càlcul Dinàmic)</h3>
                </div>
                <div class="card-body text-center">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h5 class="mb-0">COST TOTAL RECEPTA</h5>
                            <h2 class="display-4 text-bold" id="live-total-cost">0.00 €</h2>
                        </div>
                        <div class="col-md-4 border-left border-right">
                            <h6 class="mb-0">COST PER RACIÓ / UNITAT</h6>
                            <h3 id="live-portion-cost">0.00 €</h3>
                            <hr style="border-color: rgba(255,255,255,0.5)">
                            <div class="form-group mb-2">
                                <label for="live-profit-margin">Marge de benefici desitjat (%)</label>
                                <input type="number" id="live-profit-margin" class="form-control text-center mx-auto text-dark" style="width: 120px; font-weight: bold; font-size: 1.2rem;" value="0" min="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h5 class="mb-0">PVP SUGGERIT (TOTAL)</h5>
                            <h2 class="display-5 text-bold text-warning" id="live-pvp-total">0.00 €</h2>
                            <h6 class="mb-0 mt-2">PVP PER RACIÓ</h6>
                            <h3 class="text-warning font-weight-bold" id="live-pvp-portion">0.00 €</h3>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            
            <div>
                <button type="submit" id="save-recipe-btn" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Guardar Recepta i Escandall</button>
                <a href="{{ route('recipes.index') }}" class="btn btn-secondary btn-lg">Tornar</a>
            </div>
        </form>
    </div>
</div>

<template id="ingredient-template">
    <tr class="ingredient-row">
        <td class="align-middle text-center">
            <input type="hidden" name="ingredients[__INDEX__][sub_elaboration]" class="sub-elab-input" value="">
            <i class="fas fa-arrows-alt text-muted drag-handle" style="cursor: grab;"></i>
        </td>
        <td>
            <select name="ingredients[__INDEX__][ingredient_id]" class="form-control ingredient-select">
                <option value="" data-price="0" data-measure="">-- Selecciona Ingredient --</option>
                @foreach($availableIngredients as $ai)
                    <option value="{{ $ai->id }}" data-price="{{ $ai->price }}" data-measure="{{ $ai->measure_unit }}">{{ $ai->name }} ({{$ai->price}}€/{{$ai->measure_unit}})</option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="number" step="0.001" name="ingredients[__INDEX__][quantity]" class="form-control ingredient-qty" placeholder="Ex: 500">
        </td>
        <td>
            <select name="ingredients[__INDEX__][unit]" class="form-control ingredient-unit">
                @foreach(['kg', 'gr', 'Litre', 'ml', 'uni', 'c/S'] as $u)
                    <option value="{{ $u }}">{{ $u }}</option>
                @endforeach
            </select>
        </td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
    </tr>
</template>

<template id="step-template">
    <div class="card bg-light step-row mb-3">
        <div class="card-body">
            <input type="hidden" name="steps[__INDEX__][sub_elaboration]" class="sub-elab-step-input" value="">
            <div class="row">
                <div class="col-md-1 d-flex align-items-center justify-content-center">
                    <i class="fas fa-arrows-alt text-muted drag-handle fa-2x" style="cursor: grab;"></i>
                </div>
                <div class="col-md-7">
                    <label>Descripció del Pas</label>
                    <textarea name="steps[__INDEX__][description]" class="form-control" rows="3" placeholder="Posa la farina al bol..."></textarea>
                </div>
                <div class="col-md-3">
                    <label>Fotografia (Opcional)</label>
                    <input type="file" name="steps[__INDEX__][photo]" class="form-control-file">
                </div>
                <div class="col-md-1 d-flex align-items-center">
                    <button type="button" class="btn btn-danger btn-sm remove-step"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        </div>
    </div>
</template>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    let ingIndex = {{ isset($recipe) ? $recipe->ingredients->count() : 0 }};
    let stepIndex = {{ isset($recipe) ? $recipe->steps->count() : 0 }};

    document.getElementById('add-ingredient').addEventListener('click', function() {
        let template = document.getElementById('ingredient-template').innerHTML;
        template = template.replace(/__INDEX__/g, ingIndex++);
        document.getElementById('ingredients-container').insertAdjacentHTML('beforeend', template);
    });

    document.getElementById('add-step').addEventListener('click', function() {
        let template = document.getElementById('step-template').innerHTML;
        template = template.replace(/__INDEX__/g, stepIndex++);
        document.getElementById('steps-container').insertAdjacentHTML('beforeend', template);
    });

    document.getElementById('add-sub-elab-ing').addEventListener('click', function() {
        let html = `
            <tr class="sub-elaboration-header bg-light">
                <td class="align-middle text-center"><i class="fas fa-arrows-alt text-muted drag-handle" style="cursor: grab;"></i></td>
                <td colspan="3"><input type="text" class="form-control sub-elab-name font-weight-bold text-primary" placeholder="Nom de la sub-elaboració (ex: Massa Trencada)"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
            </tr>
        `;
        document.getElementById('ingredients-container').insertAdjacentHTML('beforeend', html);
    });

    document.getElementById('add-sub-elab-step').addEventListener('click', function() {
        let html = `
            <div class="sub-elaboration-step-header bg-info text-white p-2 mb-3 rounded d-flex justify-content-between align-items-center">
                <div><i class="fas fa-arrows-alt mr-2 drag-handle" style="cursor: grab;"></i></div>
                <input type="text" class="form-control sub-elab-step-name w-75 font-weight-bold" placeholder="Nom de la sub-elaboració (ex: Massa Trencada)">
                <button type="button" class="btn btn-danger btn-sm remove-step-header"><i class="fas fa-trash"></i></button>
            </div>
        `;
        document.getElementById('steps-container').insertAdjacentHTML('beforeend', html);
    });

    document.addEventListener('click', function(e) {
        if (e.target && e.target.closest('.remove-row')) {
            e.target.closest('tr').remove();
        }
        if (e.target && e.target.closest('.remove-step')) {
            e.target.closest('.step-row').remove();
        }
        if (e.target && e.target.closest('.remove-step-header')) {
            e.target.closest('.sub-elaboration-step-header').remove();
        }
    });
    document.getElementById('save-recipe-btn').addEventListener('click', function(e) {
        e.preventDefault(); // Evitem l'enviament directe per reindexar abans
        
        // Ingredients sub-elaborations
        let currentSubElab = '';
        let newIngIndex = 0;
        document.querySelectorAll('#ingredients-container tr').forEach(tr => {
            if (tr.classList.contains('sub-elaboration-header')) {
                let input = tr.querySelector('.sub-elab-name');
                currentSubElab = input ? input.value : '';
            } else if (tr.classList.contains('ingredient-row')) {
                // Re-index attributes to match DOM order exactly
                tr.querySelectorAll('input[name], select[name]').forEach(input => {
                    input.name = input.name.replace(/ingredients\[\d+\]/, `ingredients[${newIngIndex}]`);
                });
                
                let hiddenInput = tr.querySelector('.sub-elab-input');
                if (!hiddenInput) {
                    hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.className = 'sub-elab-input';
                    hiddenInput.name = `ingredients[${newIngIndex}][sub_elaboration]`;
                    let firstTd = tr.querySelector('td');
                    if(firstTd) firstTd.appendChild(hiddenInput);
                }
                hiddenInput.value = currentSubElab;
                newIngIndex++;
            }
        });

        // Steps sub-elaborations
        let currentSubElabStep = '';
        let newStepIndex = 0;
        const stepElements = document.getElementById('steps-container').children;
        for(let el of stepElements) {
            if (el.classList.contains('sub-elaboration-step-header')) {
                let input = el.querySelector('.sub-elab-step-name');
                currentSubElabStep = input ? input.value : '';
            } else if (el.classList.contains('step-row')) {
                // Re-index attributes to match DOM order exactly
                el.querySelectorAll('textarea[name], input[name], select[name]').forEach(input => {
                    input.name = input.name.replace(/steps\[\d+\]/, `steps[${newStepIndex}]`);
                });

                let hiddenInput = el.querySelector('.sub-elab-step-input');
                if (!hiddenInput) {
                    hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.className = 'sub-elab-step-input';
                    hiddenInput.name = `steps[${newStepIndex}][sub_elaboration]`;
                    let firstDiv = el.querySelector('.card-body');
                    if(firstDiv) firstDiv.appendChild(hiddenInput);
                }
                hiddenInput.value = currentSubElabStep;
                newStepIndex++;
            }
        }
        
        // Ara enviem el formulari un cop els camps estan a lloc
        document.getElementById('recipe-form').submit();
    });

    // Lògica de canvi de categoria
    const categorySelect = document.getElementById('recipe_category');
    
    function updateCategoryUI() {
        const cat = categorySelect.value;
        
        // Amagar tots els blocs tècnics
        document.querySelectorAll('.tech-block').forEach(el => el.classList.add('d-none'));
        
        // Mostrar blocs universals i de forn per defecte
        document.querySelectorAll('.cook-field').forEach(el => el.classList.remove('d-none'));
        
        if (cat === 'Mousses, Bavaroises i Semifreds') {
            document.querySelectorAll('.cook-field').forEach(el => el.classList.add('d-none'));
            document.getElementById('tech-mousses').classList.remove('d-none');
        } 
        else if (cat === 'Pa, Brioixeria i Masses Fermentades') {
            document.getElementById('tech-pa').classList.remove('d-none');
        }
        else if (cat === 'Cremes, Farcits i Ganaches') {
            document.querySelectorAll('.cook-field').forEach(el => el.classList.add('d-none'));
            document.getElementById('tech-cremes').classList.remove('d-none');
        }
        else if (cat === 'Bescuits, Pà de Pessic i Masses Fornejades' || cat === 'Pasta de té') {
            document.getElementById('tech-bescuits').classList.remove('d-none');
        }
        else if (cat === 'Glasejats i Banys') {
            document.querySelectorAll('.cook-field').forEach(el => el.classList.add('d-none'));
            document.getElementById('tech-glasejats').classList.remove('d-none');
        }
        else if (cat === 'Xocolateria i Bombons') {
            document.querySelectorAll('.cook-field').forEach(el => el.classList.add('d-none'));
            document.getElementById('tech-xoco').classList.remove('d-none');
        }
        else if (cat === 'Sucre bullit, Caramels i Confitures') {
            document.getElementById('tech-sucre').classList.remove('d-none');
        }
    }

    const familySelect = document.getElementById('recipe_family');
    const familyContainer = document.getElementById('family-container');
    const currentFamily = "{{ old('family', $recipe->family ?? '') }}";
    
    const taxonomy = {
        'Primer Plat': ['Freds', 'Calents'],
        'Segon Plat': ['Peix', 'Marisc', 'Carn', 'Aviram'],
        'Arrossos': ['Sec (Paella / Cassola)', 'Melós', 'Caldós']
    };

    function updateFamilyUI() {
        const cat = categorySelect.value;
        const families = taxonomy[cat] || [];
        
        familySelect.innerHTML = '';
        if (families.length > 0) {
            familyContainer.classList.remove('d-none');
            familySelect.innerHTML = '<option value="">-- Selecciona --</option>';
            families.forEach(fam => {
                const isSelected = (fam === currentFamily) ? 'selected' : '';
                familySelect.innerHTML += `<option value="${fam}" ${isSelected}>${fam}</option>`;
            });
        } else {
            familyContainer.classList.add('d-none');
            familySelect.innerHTML = '<option value="">-- Sense Família --</option>';
        }
    }

    categorySelect.addEventListener('change', function() {
        updateCategoryUI();
        updateFamilyUI();
    });
    updateCategoryUI(); // Executar al carregar la pàgina
    updateFamilyUI();

    // Funcio de calcul en viu de l'escandall i el PVP
    function calculateTotalCost() {
        let totalCost = 0;
        document.querySelectorAll('#ingredients-container .ingredient-row').forEach(row => {
            const selectEl = row.querySelector('.ingredient-select');
            const qtyEl = row.querySelector('.ingredient-qty');
            const unitEl = row.querySelector('.ingredient-unit');
            
            if (selectEl && qtyEl && unitEl && selectEl.value) {
                const option = selectEl.options[selectEl.selectedIndex];
                const basePrice = parseFloat(option.dataset.price) || 0;
                const baseUnit = option.dataset.measure; 
                const recipeQty = parseFloat(qtyEl.value) || 0;
                const recipeUnit = unitEl.value; 
                
                let costPerSmallUnit = basePrice;
                if (['kg', 'Litre'].includes(baseUnit)) costPerSmallUnit = basePrice / 1000;
                
                let qtyInSmallUnits = recipeQty;
                if (['kg', 'Litre'].includes(recipeUnit)) qtyInSmallUnits = recipeQty * 1000;
                else if (recipeUnit === 'c/S') qtyInSmallUnits = recipeQty * 15;
                
                totalCost += (qtyInSmallUnits * costPerSmallUnit);
            }
        });
        
        const portionsInput = document.getElementById('recipe-portions');
        const portions = portionsInput ? (parseFloat(portionsInput.value) || 1) : 1;
        const marginInput = document.getElementById('live-profit-margin');
        const margin = marginInput ? (parseFloat(marginInput.value) || 0) : 0;
        
        document.getElementById('live-total-cost').innerText = totalCost.toFixed(2) + ' €';
        document.getElementById('live-portion-cost').innerText = (totalCost / portions).toFixed(2) + ' €';
        
        let pvpTotal = totalCost * (1 + (margin / 100));
        document.getElementById('live-pvp-total').innerText = pvpTotal.toFixed(2) + ' €';
        document.getElementById('live-pvp-portion').innerText = (pvpTotal / portions).toFixed(2) + ' €';
    }

    // Events de la calculadora
    document.getElementById('ingredients-container').addEventListener('change', function(e) {
        if (e.target.classList.contains('ingredient-select') || e.target.classList.contains('ingredient-qty') || e.target.classList.contains('ingredient-unit')) {
            calculateTotalCost();
        }
    });
    document.getElementById('ingredients-container').addEventListener('input', function(e) {
        if (e.target.classList.contains('ingredient-qty')) calculateTotalCost();
    });
    
    const liveProfitMargin = document.getElementById('live-profit-margin');
    if (liveProfitMargin) liveProfitMargin.addEventListener('input', calculateTotalCost);

    // Lògica per escalar ingredients al canviar les racions
    const portionsInput = document.getElementById('recipe-portions');
    if (portionsInput) {
        let lastPortions = parseFloat(portionsInput.value) || 1;
        
        portionsInput.addEventListener('change', function() {
            let currentPortions = parseFloat(this.value);
            
            // Si el valor no és vàlid, no fem res o el restablim
            if (isNaN(currentPortions) || currentPortions <= 0) {
                return;
            }
            
            let ratio = currentPortions / lastPortions;
            
            // Trobar tots els camps de quantitat d'ingredients (tant els existents com els nous afegits)
            document.querySelectorAll('#ingredients-container .ingredient-qty').forEach(input => {
                let currentQty = parseFloat(input.value);
                if (!isNaN(currentQty) && currentQty > 0) {
                    // Calculem la nova quantitat i evitem massa decimals
                    let newQty = Number((currentQty * ratio).toFixed(4));
                    input.value = newQty;
                }
            });
            
            // Actualitzem les racions "base" a la nova xifra perquè els futurs canvis es calculin bé
            lastPortions = currentPortions;
            calculateTotalCost();
        });
        
        // A més, si s'escriu a Racions, només recalcul·lem la calculadora live sense escalar ingredients encara
        portionsInput.addEventListener('input', calculateTotalCost);
    }
    
    // Crida inicial per emplenar les dades
    setTimeout(calculateTotalCost, 500);

    // Init Sortable
    if (typeof Sortable !== 'undefined') {
        new Sortable(document.getElementById('ingredients-container'), {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'bg-warning'
        });
        
        new Sortable(document.getElementById('steps-container'), {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'bg-warning'
        });
    }
</script>
@stop

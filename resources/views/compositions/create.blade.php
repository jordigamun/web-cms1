@extends('adminlte::page')

@section('title', isset($composition) ? 'Editar Postre' : 'Crear Nou Postre')

@section('content_header')
    <h1>{{ isset($composition) ? 'Editar Postre: ' . $composition->name : 'Crear Nou Postre de Restaurant' }}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($composition) ? route('compositions.update', $composition) : route('compositions.store') }}" method="POST">
                @csrf
                @if(isset($composition))
                    @method('PUT')
                @endif
                
                <div class="row">
                    <div class="col-md-8 form-group">
                        <label>Nom del Plat / Composició</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name', $composition->name ?? '') }}" placeholder="Ex: Menú Degustació Tardor - Postre">
                    </div>
                    
                    <div class="col-md-4 form-group">
                        <label>Tipus</label>
                        <select name="type" class="form-control" required>
                            <option value="pre-postre" {{ (old('type', $composition->type ?? '') == 'pre-postre') ? 'selected' : '' }}>Pre-postre</option>
                            <option value="postre" {{ (old('type', $composition->type ?? 'postre') == 'postre') ? 'selected' : '' }}>Postre</option>
                            <option value="petit-fours" {{ (old('type', $composition->type ?? '') == 'petit-fours') ? 'selected' : '' }}>Petit-fours</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Descripció o Notes d'emplatat</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $composition->description ?? '') }}</textarea>
                </div>

                <hr>

                <h4 class="mb-3 text-primary">Receptes que formen aquest plat</h4>
                
                <table class="table table-sm" id="recipes-table">
                    <thead>
                        <tr>
                            <th>Recepta / Elaboració</th>
                            <th>Quantitat</th>
                            <th>Unitat</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="recipes-container">
                        @if(isset($composition) && $composition->recipes->count() > 0)
                            @foreach($composition->recipes as $index => $compRecipe)
                                <tr>
                                    <td>
                                        <select name="recipes[{{ $index }}][recipe_id]" class="form-control">
                                            <option value="">-- Selecciona Recepta --</option>
                                            @foreach($availableRecipes as $ar)
                                                <option value="{{ $ar->id }}" {{ $ar->id == $compRecipe->id ? 'selected' : '' }}>{{ $ar->title }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="0.001" name="recipes[{{ $index }}][quantity]" class="form-control" value="{{ $compRecipe->pivot->quantity }}">
                                    </td>
                                    <td>
                                        <select name="recipes[{{ $index }}][unit]" class="form-control">
                                            @foreach(['kg', 'gr', 'Litre', 'ml', 'uni', 'c/S'] as $u)
                                                <option value="{{ $u }}" {{ $compRecipe->pivot->unit == $u ? 'selected' : '' }}>{{ $u }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                <button type="button" class="btn btn-outline-success btn-sm mb-4" id="add-recipe"><i class="fas fa-plus"></i> Afegir Recepta al Plat</button>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Composició</button>
                    <a href="{{ route('compositions.index') }}" class="btn btn-secondary">Cancel·lar</a>
                </div>
            </form>
        </div>
    </div>

<template id="recipe-template">
    <tr>
        <td>
            <select name="recipes[__INDEX__][recipe_id]" class="form-control">
                <option value="">-- Selecciona Recepta --</option>
                @foreach($availableRecipes as $ar)
                    <option value="{{ $ar->id }}">{{ $ar->title }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="number" step="0.001" name="recipes[__INDEX__][quantity]" class="form-control" placeholder="Ex: 50">
        </td>
        <td>
            <select name="recipes[__INDEX__][unit]" class="form-control">
                @foreach(['kg', 'gr', 'Litre', 'ml', 'uni', 'c/S'] as $u)
                    <option value="{{ $u }}">{{ $u }}</option>
                @endforeach
            </select>
        </td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
    </tr>
</template>
@stop

@section('js')
<script>
    let recIndex = {{ isset($composition) ? $composition->recipes->count() : 0 }};

    document.getElementById('add-recipe').addEventListener('click', function() {
        let template = document.getElementById('recipe-template').innerHTML;
        template = template.replace(/__INDEX__/g, recIndex++);
        document.getElementById('recipes-container').insertAdjacentHTML('beforeend', template);
    });

    document.addEventListener('click', function(e) {
        if (e.target && e.target.closest('.remove-row')) {
            e.target.closest('tr').remove();
        }
    });
</script>
@stop

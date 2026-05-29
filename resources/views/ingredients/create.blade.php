@extends('adminlte::page')

@section('title', isset($ingredient) ? 'Editar Ingredient' : 'Crear Ingredient')

@section('content_header')
    <h1>{{ isset($ingredient) ? 'Editar Ingredient: ' . $ingredient->name : 'Afegir Nou Ingredient' }}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">Més atenció! Revisa els camps.</div>
            @endif

            <form action="{{ isset($ingredient) ? route('ingredients.update', $ingredient) : route('ingredients.store') }}" method="POST">
                @csrf
                @if(isset($ingredient))
                    @method('PUT')
                @endif
                
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="name">Nom / Producte</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" required 
                               value="{{ old('name', $ingredient->name ?? '') }}" placeholder="Ex: Sucre Blanc">
                        @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label for="category">Categoria</label>
                        <select name="category" id="category" class="form-control @error('category') is-invalid @enderror">
                            <option value="">-- Sense Categoria --</option>
                            @foreach([
                                'Fruita Seca i Llavors',
                                'Xocolates i Cacau',
                                'Lactis i Ous',
                                'Carns i Aviram',
                                'Espècies, Aromes i Condiments',
                                'Farines, Sèmoles i Amidons',
                                'Mermelades i Fruita Assecada',
                                'Hortalisses i Tubercles'
                            ] as $cat)
                                <option value="{{ $cat }}" {{ (old('category', $ingredient->category ?? '') == $cat) ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-md-2 form-group">
                        <label for="price">Preu</label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" name="price" id="price" class="form-control @error('price') is-invalid @enderror" required 
                                   value="{{ old('price', $ingredient->price ?? '') }}" placeholder="Ex: 1.50">
                            <div class="input-group-append">
                                <span class="input-group-text">€</span>
                            </div>
                            @error('price') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-md-2 form-group">
                        <label for="measure_unit">Per Unitat</label>
                        <select name="measure_unit" id="measure_unit" class="form-control @error('measure_unit') is-invalid @enderror" required>
                            @foreach(['kg', 'Litre', 'uni', 'gr', 'ml', 'c/S'] as $unit)
                                <option value="{{ $unit }}" {{ (old('measure_unit', $ingredient->measure_unit ?? '') == $unit) ? 'selected' : '' }}>{{ $unit }}</option>
                            @endforeach
                        </select>
                        @error('measure_unit') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                    <a href="{{ route('ingredients.index') }}" class="btn btn-secondary">Cancel·lar</a>
                </div>
            </form>
        </div>
    </div>
@stop

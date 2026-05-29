@extends('adminlte::page')

@section('title', 'Ingredients i Escandalls')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Base d'Ingredients</h1>
        <div class="d-flex">
            <form action="{{ route('ingredients.import') }}" method="POST" enctype="multipart/form-data" class="form-inline mr-3">
                @csrf
                <div class="input-group input-group-sm">
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" name="csv_file" id="csv_file" accept=".csv" required>
                        <label class="custom-file-label" for="csv_file">Arxiu .CSV</label>
                    </div>
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit"><i class="fas fa-file-import"></i> Pujar Llista</button>
                    </div>
                </div>
            </form>

            <a href="{{ url('ingredients/reset-table') }}" class="btn btn-sm btn-danger d-flex align-items-center mr-2" onclick="return confirm('ATENCIÓ: Això esborrarà TOTS els ingredients de la base de dades. Segur que vols fer un reset total?');">
                <i class="fas fa-trash-alt mr-1"></i> Buidar Base de Dades
            </a>

            <a href="{{ route('ingredients.create') }}" class="btn btn-sm btn-success d-flex align-items-center">
                <i class="fas fa-plus mr-1"></i> Afegir Ingredient
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('ingredients.bulk-destroy') }}" method="POST" id="bulk-delete-form">
                @csrf
                @method('DELETE')
                
                <div class="mb-3">
                    <button type="button" class="btn btn-sm btn-danger" id="bulk-delete-btn" disabled>
                        <i class="fas fa-trash"></i> Esborrar Seleccionats
                    </button>
                </div>

                <table class="table table-hover table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th style="width: 40px; text-align: center;">
                                <input type="checkbox" id="select-all">
                            </th>
                            <th>Nom d'Ingredient</th>
                            <th>Categoria</th>
                            <th>Preu Base</th>
                            <th>Unitat de Mesura</th>
                            <th>Accions</th>
                        </tr>
                </thead>
                <tbody>
                    @forelse($ingredients as $ingredient)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" name="ids[]" value="{{ $ingredient->id }}" class="ingredient-checkbox">
                            </td>
                            <td>{{ $ingredient->name }}</td>
                            <td>{{ $ingredient->category ?? '-' }}</td>
                            <td>{{ number_format($ingredient->price, 2) }} €</td>
                            <td>{{ $ingredient->measure_unit }}</td>
                            <td>
                                <a href="{{ route('ingredients.edit', $ingredient) }}" class="btn btn-sm btn-warning" title="Editar"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('ingredients.destroy', $ingredient) }}" method="POST" class="d-inline" onsubmit="return confirm('Segur que vols esborrar-ho?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Encara no hi ha cap ingredient a la base de dades.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="mt-3 d-flex justify-content-center">
                {{ $ingredients->links() }}
            </div>
            </form>
        </div>
    </div>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.ingredient-checkbox');
        const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
        const bulkDeleteForm = document.getElementById('bulk-delete-form');

        function updateDeleteButton() {
            const checkedCount = document.querySelectorAll('.ingredient-checkbox:checked').length;
            if (bulkDeleteBtn) {
                bulkDeleteBtn.disabled = checkedCount === 0;
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => {
                    cb.checked = this.checked;
                });
                updateDeleteButton();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                updateDeleteButton();
                if (!this.checked && selectAll.checked) {
                    selectAll.checked = false;
                }
                const allChecked = document.querySelectorAll('.ingredient-checkbox:checked').length === checkboxes.length;
                if (allChecked && checkboxes.length > 0) {
                    selectAll.checked = true;
                }
            });
        });

        if (bulkDeleteBtn) {
            bulkDeleteBtn.addEventListener('click', function () {
                if (confirm('Segur que vols esborrar els ingredients seleccionats? Aquesta acció no es pot desfer.')) {
                    bulkDeleteForm.submit();
                }
            });
        }
    });
</script>
@stop

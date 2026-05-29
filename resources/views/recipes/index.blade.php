@extends('adminlte::page')

@section('title', request('category') ? 'Receptes: ' . request('category') : 'Llistat de Receptes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>{{ request('category') ? 'Receptes: ' . request('category') : 'Llistat de Receptes' }}</h1>
        @can('manage-recipes-ingredients')
        <a href="{{ route('recipes.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Nova Recepta
        </a>
        @endcan
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-hover table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Títol</th>
                        <th>Categoria</th>
                        <th>Dificultat</th>
                        <th>Racions</th>
                        <th>Cost Escandall</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recipes as $recipe)
                        <tr>
                            <td>{{ $recipe->id }}</td>
                            <td>{{ $recipe->title }}</td>
                            <td>
                                {{ $recipe->category }}
                                @if($recipe->family)
                                    <br><small class="text-muted">{{ $recipe->family }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge @if($recipe->difficulty == 'Bàsic') badge-info @elseif($recipe->difficulty == 'Mitja') badge-warning @else badge-danger @endif">
                                    {{ $recipe->difficulty }}
                                </span>
                            </td>
                            <td>{{ $recipe->portions }}</td>
                            <td>
                                <strong>{{ number_format($recipe->escandall_cost, 2) }} €</strong>
                                <small class="text-muted">({{ number_format($recipe->escandall_cost / $recipe->portions, 2) }} €/ració)</small>
                            </td>
                            <td>
                                <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-sm btn-primary" title="Veure"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('recipes.print', $recipe) }}" target="_blank" class="btn btn-sm btn-dark" title="Generar PDF"><i class="fas fa-file-pdf"></i></a>
                                <a href="{{ route('recipes.escandall', $recipe) }}" target="_blank" class="btn btn-sm btn-success" title="Scandall PDF"><i class="fas fa-file-invoice-dollar"></i></a>
                                @can('manage-recipes-ingredients')
                                <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-sm btn-warning" title="Editar"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" class="d-inline" onsubmit="return confirm('Segur que vols esborrar-la?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit" title="Esborrar"><i class="fas fa-trash"></i></button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Encara no hi ha cap recepta. 
                            @can('manage-recipes-ingredients')
                                <a href="{{ route('recipes.create') }}">Crea'n una!</a>
                            @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

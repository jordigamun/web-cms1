@extends('adminlte::page')

@section('title', 'Postres de Restaurant')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gestió de Postres de Restaurant</h1>
        @can('manage-recipes-ingredients')
        <a href="{{ route('compositions.create') }}" class="btn btn-sm btn-success d-flex align-items-center">
            <i class="fas fa-plus mr-1"></i> Nova Composició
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
                        <th>Nom del Plat</th>
                        <th>Tipus</th>
                        <th>Receptes Incloses</th>
                        <th>Cost (Escandall)</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compositions as $comp)
                        <tr>
                            <td><strong>{{ $comp->name }}</strong></td>
                            <td>
                                @if($comp->type == 'pre-postre')
                                    <span class="badge badge-info">Pre-postre</span>
                                @elseif($comp->type == 'postre')
                                    <span class="badge badge-primary">Postre</span>
                                @else
                                    <span class="badge badge-warning">Petit-Fours</span>
                                @endif
                            </td>
                            <td>
                                <ul class="mb-0 pl-3">
                                @forelse($comp->recipes as $recipe)
                                    <li>{{ $recipe->title }} ({{ $recipe->pivot->quantity }}{{ $recipe->pivot->unit }})</li>
                                @empty
                                    <li class="text-muted">Cap recepta associada</li>
                                @endforelse
                                </ul>
                            </td>
                            <td class="text-success font-weight-bold">
                                {{ number_format($comp->escandall_cost, 2, ',', '.') }} €
                            </td>
                            <td>
                                <a href="{{ route('compositions.show', $comp) }}" class="btn btn-sm btn-info" title="Veure Escandall Detallat"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('compositions.print', $comp) }}" class="btn btn-sm btn-dark" title="Imprimir Receptari" target="_blank"><i class="fas fa-print"></i></a>
                                @can('manage-recipes-ingredients')
                                <a href="{{ route('compositions.edit', $comp) }}" class="btn btn-sm btn-warning" title="Editar"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('compositions.destroy', $comp) }}" method="POST" class="d-inline" onsubmit="return confirm('Segur que vols esborrar aquesta composició?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Encara no has creat cap composició.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

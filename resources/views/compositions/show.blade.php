@extends('adminlte::page')

@section('title', $composition->name)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>{{ $composition->name }}</h1>
        <div>
            <a href="{{ route('compositions.print', $composition) }}" class="btn btn-primary" target="_blank"><i class="fas fa-print"></i> Imprimir</a>
            @can('manage-recipes-ingredients')
            <a href="{{ route('compositions.edit', $composition) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Editar</a>
            @endcan
            <a href="{{ route('compositions.index') }}" class="btn btn-secondary">Tornar</a>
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
                        <b>Tipus</b> <a class="float-right badge badge-info text-capitalize">{{ str_replace('-', ' ', $composition->type) }}</a>
                    </li>
                </ul>
                @if($composition->description)
                    <strong><i class="fas fa-align-left mr-1"></i> Descripció / Emplatat</strong>
                    <p class="text-muted mt-2">
                        {!! nl2br(e($composition->description)) !!}
                    </p>
                @endif
            </div>
        </div>

        <!-- QUADRE CALC ESCANDALL -->
        <div class="card bg-success text-white">
            <div class="card-header">
                <h3 class="card-title text-bold"><i class="fas fa-calculator"></i> Escandall Total del Plat</h3>
            </div>
            <div class="card-body text-center">
                <h5 class="mb-0">COST TOTAL PLAT</h5>
                <h2 class="display-4 text-bold" id="show-total-cost" data-cost="{{ $composition->escandall_cost }}">{{ number_format($composition->escandall_cost, 2) }} €</h2>
                
                <hr style="border-color: rgba(255,255,255,0.5)">
                <div class="form-group mb-2">
                    <label for="show-profit-margin">Marge de benefici desitjat (%)</label>
                    <input type="number" id="show-profit-margin" class="form-control text-center mx-auto text-dark" style="width: 120px; font-size: 1.2rem; font-weight: bold;" value="0" min="0">
                    <small class="text-white-50">S'aplicarà com a increment sobre el cost</small>
                </div>
                
                <div class="mt-3 p-3 rounded" style="background-color: rgba(0,0,0,0.2);">
                    <h5 class="mb-0">PVP SUGGERIT</h5>
                    <h2 class="display-5 text-bold text-warning" id="show-pvp-total">{{ number_format($composition->escandall_cost, 2) }} €</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- RECEPTES I ELABORACIÓ -->
    <div class="col-md-8">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list"></i> Receptes que componen el plat</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Elaboració</th>
                            <th>Quantitat al Plat</th>
                            <th>Cost Unitari (per gram/ml)</th>
                            <th class="text-right">Cost Imputat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($composition->recipes as $recipe)
                            @php
                                $costPerGram = $recipe->cost_per_gram;
                                
                                $pivotQty = $recipe->pivot->quantity;
                                $pivotUnit = $recipe->pivot->unit;
                                
                                $qtyGrams = $pivotQty;
                                if (in_array($pivotUnit, ['kg', 'Litre'])) {
                                    $qtyGrams = $pivotQty * 1000;
                                } elseif ($pivotUnit == 'c/S') {
                                    $qtyGrams = $pivotQty * 15;
                                }
                                
                                $imputedCost = $qtyGrams * $costPerGram;
                            @endphp
                            <tr>
                                <td><a href="{{ route('recipes.show', $recipe) }}" target="_blank"><strong>{{ $recipe->title }}</strong></a></td>
                                <td>{{ rtrim(rtrim(number_format($pivotQty, 3), '0'), '.') }} {{ $pivotUnit }}</td>
                                <td class="text-muted"><small>{{ number_format($costPerGram, 4) }} € / gr</small></td>
                                <td class="text-right font-weight-bold">{{ number_format($imputedCost, 2) }} €</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-light">
                            <td colspan="3" class="text-right"><strong>TOTAL ESCANDALL:</strong></td>
                            <td class="text-right text-success font-weight-bold" style="font-size: 1.2rem;">{{ number_format($composition->escandall_cost, 2) }} €</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const marginInput = document.getElementById('show-profit-margin');
        const pvpTotalEl = document.getElementById('show-pvp-total');
        const costTotalEl = document.getElementById('show-total-cost');
        
        if (marginInput && costTotalEl && pvpTotalEl) {
            const baseCostTotal = parseFloat(costTotalEl.dataset.cost) || 0;
            const compositionId = "{{ $composition->id }}";
            const storageKey = 'composition_margin_' + compositionId;

            // Carregar marge desat si existeix
            const savedMargin = localStorage.getItem(storageKey);
            if (savedMargin !== null) {
                marginInput.value = savedMargin;
            }

            function calculatePVP() {
                let margin = parseFloat(marginInput.value) || 0;
                
                // Emmagatzemar a localStorage
                localStorage.setItem(storageKey, marginInput.value);

                // Calculem el PVP com Cost + (Cost * Marge / 100)
                let pvpTotal = baseCostTotal * (1 + (margin / 100));
                
                pvpTotalEl.innerText = pvpTotal.toFixed(2) + ' €';
            }

            marginInput.addEventListener('input', calculatePVP);
            marginInput.addEventListener('change', calculatePVP);
            
            // Càlcul inicial en carregar la pàgina
            calculatePVP();
        }
    });
</script>
@stop

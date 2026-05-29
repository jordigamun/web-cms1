@extends('adminlte::page')

@section('title', 'Editar Usuari')

@section('content_header')
    <h1>Editar Usuari: {{ $user->name }}</h1>
@stop

@section('content')
    <div class="card card-warning">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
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

                <div class="form-group">
                    <label for="name">Nom</label>
                    <input type="text" name="name" class="form-control" id="name" value="{{ old('name', $user->name) }}" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Correu Electrònic</label>
                    <input type="email" name="email" class="form-control" id="email" value="{{ old('email', $user->email) }}" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Rol de l'Usuari</label>
                    <select name="role" id="role" class="form-control" required>
                        <option value="basic" {{ old('role', $user->role) == 'basic' ? 'selected' : '' }}>Basic (Només veure i imprimir)</option>
                        <option value="normal" {{ old('role', $user->role) == 'normal' ? 'selected' : '' }}>Normal (Pot gestionar receptes i ingredients)</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Gestió total i usuaris)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Nova Contrasenya (Deixar en blanc per no canviar)</label>
                    <input type="password" name="password" class="form-control" id="password">
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar Nova Contrasenya</label>
                    <input type="password" name="password_confirmation" class="form-control" id="password_confirmation">
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-warning">Actualitzar Usuari</button>
                <a href="{{ route('users.index') }}" class="btn btn-default">Cancel·lar</a>
            </div>
        </form>
    </div>
@stop

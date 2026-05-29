@extends('adminlte::page')

@section('title', 'Nou Usuari')

@section('content_header')
    <h1>Crear Nou Usuari</h1>
@stop

@section('content')
    <div class="card card-primary">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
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
                    <input type="text" name="name" class="form-control" id="name" placeholder="Escriu el nom" value="{{ old('name') }}" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Correu Electrònic</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="correu@exemple.com" value="{{ old('email') }}" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Rol de l'Usuari</label>
                    <select name="role" id="role" class="form-control" required>
                        <option value="basic" {{ old('role') == 'basic' ? 'selected' : '' }}>Basic (Només veure i imprimir)</option>
                        <option value="normal" {{ old('role') == 'normal' ? 'selected' : '' }}>Normal (Pot gestionar receptes i ingredients)</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Gestió total i usuaris)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Contrasenya</label>
                    <input type="password" name="password" class="form-control" id="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar Contrasenya</label>
                    <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar Usuari</button>
                <a href="{{ route('users.index') }}" class="btn btn-default">Cancel·lar</a>
            </div>
        </form>
    </div>
@stop

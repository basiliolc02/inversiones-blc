@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Editar Usuario</h3>
    <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="name" value="{{ $usuario->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $usuario->email }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Contraseña <small>(dejar vacío para no cambiar)</small></label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Rol</label>
            <select name="rol" class="form-control">
                @foreach($roles as $r)
                <option value="{{ $r }}" {{ $usuario->hasRole($r) ? 'selected' : '' }}>
                    {{ ucfirst($r) }}
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
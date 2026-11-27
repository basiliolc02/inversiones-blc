@extends('layouts.app')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #0B1F3A 0%, #1E3A8A 100%);
            min-height: 100vh;
            color: #F8FAFC;
            padding: 60px 0 100px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .subtitulo {
            color: #94A3B8;
            margin-bottom: 30px;
        }

        .card {
            background: #FFFFFF;
            color: #1F2937;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        h3 {
            font-size: 18px;
            margin: 25px 0 15px;
            color: #1E40AF;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #F3F4F6;
        }

        .check-item input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-success {
            background: #22C55E;
            color: white;
        }

        .btn-success:hover {
            background: #16A34A;
        }

        .btn-volver {
            background: #E5E7EB;
            color: #374151;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-volver:hover {
            background: #D1D5DB;
        }
    </style>

    <div class="container">
        <h1>Editar Accesos</h1>
        <p class="subtitulo">{{ $user->name }} — {{ $user->email }}</p>

        <form method="POST" action="{{ route('admin.usuarios.actualizar', $user) }}">
            @csrf
            @method('PUT')

            <div class="card">
                <h3>🎭 Asignar Rol</h3>
                @foreach ($roles as $rol)
                    <label class="check-item">
                        <input type="checkbox" name="roles[]" value="{{ $rol->name }}"
                            {{ in_array($rol->name, $rolesAsignados) ? 'checked' : '' }}>
                        {{ $rol->name }}
                    </label>
                @endforeach

                <h3>🔐 Permisos Directos (adicionales)</h3>
                @foreach ($permisos as $nombre => $valor)
                    <label class="check-item">
                        <input type="checkbox" name="permisos[]" value="{{ $nombre }}"
                            {{ in_array($nombre, $permisosDirectos) ? 'checked' : '' }}>
                        {{ $nombre }}
                    </label>
                @endforeach
            </div>

            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-volver">← Volver</a>
            <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
        </form>
    </div>
@endsection

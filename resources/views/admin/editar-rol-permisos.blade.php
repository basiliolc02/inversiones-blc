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

        .check-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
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

        .seleccionar {
            margin: 15px 0;
        }

        .seleccionar button {
            margin-right: 10px;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 6px;
            border: none;
            background: #E5E7EB;
        }
    </style>

    <div class="container">
        <h1>Permisos para: {{ $role->name }}</h1>
        <p class="subtitulo">Marca los permisos que tendrá este rol</p>

        <form method="POST" action="{{ route('admin.roles-permisos.actualizar', $role) }}">
            @csrf
            @method('PUT')

            <div class="seleccionar">
                <button type="button"
                    onclick="document.querySelectorAll('input[name=&quot;permisos[]&quot;]').forEach(c=>c.checked=true)">✅
                    Todos</button>
                <button type="button"
                    onclick="document.querySelectorAll('input[name=&quot;permisos[]&quot;]').forEach(c=>c.checked=false)">❌
                    Ninguno</button>
            </div>

            <div class="card">
                @foreach ($permisos as $p)
                    <label class="check-item">
                        <input type="checkbox" name="permisos[]" value="{{ $p->name }}"
                            {{ in_array($p->name, $permisosAsignados) ? 'checked' : '' }}>
                        {{ $p->name }}
                    </label>
                @endforeach
            </div>

            <a href="{{ route('admin.permisos.index') }}" class="btn btn-volver">← Volver</a>
            <button type="submit" class="btn btn-success">💾 Guardar Permisos</button>
        </form>
    </div>
@endsection

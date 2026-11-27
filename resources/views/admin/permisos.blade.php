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
            max-width: 900px;
            margin: 0 auto;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 30px;
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            background: #166534;
            color: #BBF7D0;
        }

        .card {
            background: #FFFFFF;
            color: #1F2937;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #1E40AF;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            background: #E0E7FF;
            color: #3730A3;
            margin: 3px;
            display: inline-block;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
        }

        .btn-primary {
            background: #2563EB;
            color: white;
        }
    </style>

    <div class="container">
        <h1>⚙️ Roles y Permisos</h1>

        @if (session('mensaje'))
            <div class="alert">{{ session('mensaje') }}</div>
        @endif

        @foreach ($roles as $rol)
            <div class="card">
                <h3>{{ $rol->name }}</h3>
                <p>
                    @foreach ($rol->permissions as $perm)
                        <span class="badge">{{ $perm->name }}</span>
                    @endforeach
                    @if ($rol->permissions->isEmpty())
                        <em style="color:#9CA3AF">Sin permisos asignados</em>
                    @endif
                </p>
                <a href="{{ route('admin.roles-permisos.editar', $rol) }}" class="btn btn-primary">Editar Permisos</a>
            </div>
        @endforeach

        <p style="margin-top:20px;">
            <a href="{{ route('admin.usuarios.index') }}" style="color:#93C5FD;">← Volver a Usuarios</a>
        </p>
    </div>
@endsection

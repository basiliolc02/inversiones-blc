@extends('layouts.app')

@section('content')
    <style>
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .form-control:focus {
            outline: none;
            border-color: #2563eb;
        }
        .is-invalid {
            border-color: #dc2626;
        }
        .invalid-feedback {
            color: #dc2626;
            font-size: 13px;
            margin-top: 4px;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .card-header {
            background: #f3f4f6;
            padding: 15px 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        .card-header h2 {
            font-size: 18px;
            margin: 0;
            color: #111827;
        }
        .card-body {
            padding: 20px;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .text-muted {
            color: #6b7280;
            font-size: 13px;
        }
    </style>

    <div class="container">
        <div class="card" style="max-width: 550px; margin: 30px auto;">
            <div class="card-header">
                <h2>➕ Crear Nuevo Permiso</h2>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.permisos.guardar') }}" method="POST">
                    @csrf

                    {{-- Nombre del Permiso --}}
                    <div class="form-group">
                        <label for="name">Nombre del Permiso <span style="color:red">*</span></label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="ej: ver compras, editar usuarios, exportar reportes"
                            value="{{ old('name') }}"
                            required
                            autofocus
                        >
                        <small class="text-muted">Usa nombres claros: <em>accionar-recurso</em> o <em>ver compras</em></small>
                        @error('name')
                            <span class="invalid-feedback" style="display:block">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Guard Name --}}
                    <div class="form-group">
                        <label for="guard_name">Tipo de Guardia</label>
                        <select name="guard_name" id="guard_name" class="form-control">
                            <option value="web" selected>Web (Panel interno)</option>
                            <option value="api">API (Móvil/Servicios)</option>
                        </select>
                    </div>

                    {{-- Botones --}}
                    <div style="display:flex; gap:10px; margin-top:20px;">
                        <button type="submit" class="btn" style="background: #2563eb; color:white;">
                            💾 Guardar Permiso
                        </button>
                        <a href="{{ route('admin.usuarios.index') }}" class="btn" style="background: #6b7280; color:white;">
                            ← Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

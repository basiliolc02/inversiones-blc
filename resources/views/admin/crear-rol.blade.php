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
    </style>
    <div class="container">
        <div class="card" style="max-width: 600px; margin: 30px auto;">
            <div class="card-header">
                <h2>➕ Crear Nuevo Rol</h2>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.roles.guardar') }}" method="POST">
                    @csrf

                    {{-- Nombre del Rol --}}
                    <div class="form-group">
                        <label for="name">Nombre del Rol <span style="color:red">*</span></label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="ej: cajero, administrador, gerente" value="{{ old('name') }}" required autofocus>
                        <small class="text-muted">Solo letras y guiones bajos. Sin espacios.</small>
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

                    {{-- Seleccionar Permisos --}}
                    <div class="form-group">
                        <label>Permisos Asignados</label>
                        <div
                            style="max-height: 300px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                            @foreach ($permisos as $permiso)
                                <label style="display:block; margin: 4px 0; cursor:pointer;">
                                    <input type="checkbox" name="permisos[]" value="{{ $permiso->name }}">
                                    &nbsp; {{ $permiso->name }}
                                </label>
                            @endforeach
                        </div>
                        <small class="text-muted">Selecciona qué puede hacer este rol.</small>
                    </div>

                    {{-- Botones --}}
                    <div style="display:flex; gap:10px; margin-top:20px;">
                        <button type="submit" class="btn" style="background: #2563eb; color:white;">
                            💾 Guardar Rol
                        </button>
                        <a href="{{ route('admin.usuarios.index') }}" class="btn"
                            style="background: #6b7280; color:white;">
                            ← Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

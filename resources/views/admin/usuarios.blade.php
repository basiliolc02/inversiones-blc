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
    max-width: 1000px; 
    margin: 0 auto; 
}
h1 { 
    font-size: 28px; 
    margin-bottom: 30px; 
    display: flex; 
    align-items: center; 
    gap: 10px;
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
    border-radius: 16px; 
    padding: 0; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.15); 
    overflow: hidden;
}
table { 
    width: 100%; 
    border-collapse: collapse; 
    margin: 0;
}
th, td { 
    padding: 18px 25px; 
    text-align: left; 
    border-bottom: 1px solid #E5E7EB; 
}
th { 
    background: #F3F4F6; 
    font-weight: 600; 
    color: #374151; 
    font-size: 15px;
}
td {
    font-size: 15px;
    color: #374151;
}
.btn { 
    padding: 10px 24px; 
    border-radius: 8px; 
    text-decoration: none; 
    font-weight: 600; 
    border: none; 
    cursor: pointer; 
    display: inline-block; 
    font-size: 14px;
}
.btn-primary { 
    background: #2563EB; 
    color: white; 
}
.btn-primary:hover { 
    background: #1D4ED8; 
}
.badge { 
    padding: 6px 14px; 
    border-radius: 20px; 
    font-size: 13px; 
    font-weight: 600; 
    background: #DBEAFE; 
    color: #1E40AF; 
    margin-right: 4px; 
}
.sin-rol {
    color: #9CA3AF;
    font-style: italic;
}
.enlace {
    margin-top: 25px;
    display: inline-block;
    color: #93C5FD;
    text-decoration: none;
}
.enlace:hover {
    text-decoration: underline;
}
</style>

<div class="container">
    <h1>👥 Gestión de Usuarios y Accesos</h1>

    @if(session('mensaje'))
        <div class="alert">{{ session('mensaje') }}</div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol(es)</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $u)
                <tr>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->roles->isNotEmpty())
                            @foreach($u->roles as $rol)
                                <span class="badge">{{ $rol->name }}</span>
                            @endforeach
                        @else
                            <span class="sin-rol">Sin rol</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.usuarios.editar', $u) }}" class="btn btn-primary">Editar Accesos</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <a href="{{ route('admin.permisos.index') }}" class="enlace">⚙️ Gestionar Roles y Permisos</a><br>
    <a href="{{ route('admin.roles.crear') }}" class="enlace">⚙️ Crear Nuevo Rol</a><br>
    <a href="{{ route('admin.permisos.crear') }}" class="enlace">⚙️ Crear Nuevo Permiso</a><br>
    <a href="{{ route('home') }}" class="nav-item"><span class="nav-icon">🏠</span>Home</a>

</div>
</div>
@endsection
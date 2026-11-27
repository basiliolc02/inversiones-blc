@extends('layouts.app')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #0B1F3A 0%, #1E3A8A 100%);
            min-height: 100vh;
            padding: 100px 0 100px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            color: #FFFFFF;
            font-size: 28px;
        }

        /* titulo */
        .top-section {
            background: linear-gradient(135deg, #03245b 10%, #053383 80%, #03245b 10%);
            margin: 10px 0;
            padding: 15px;
            border-radius: 16px;
        }

        .section h1 {
            font-size: 24px;
            font-weight: 900;
            text-transform: uppercase;
            text-align: center;
            color: #ffd700;
            text-shadow: 0 6px 6px rgba(4, 4, 4, 0.8);
        }

        .section p {
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-align: center;
            font-size: 11px;
            color: #b5b3b3;
            margin-top: 5px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .btn-success {
            background: #22C55E;
            color: white;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-primary {
            background: #2563EB;
            color: white;
        }

        .alert {
            background: #166534;
            color: #BBF7D0;
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 16px 25px;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
        }

        th {
            background: #F3F4F6;
            font-weight: 600;
        }

        /* ========== MODAL — VERSIÓN SIMPLE ========== */
        .modal-fondo {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal-fondo.activo {
            display: flex;
        }

        .modal-caja {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 480px;
            padding: 30px;
        }

        .modal-caja h3 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .form-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }

        .botones {
            margin-top: 25px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-gris {
            background: #e5e7eb;
            color: #333;
        }


        /* ========== MENÚ INFERIOR FIJO ========== */
        .nav-bottom {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 420px;
            background: #1e1e2f;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding: 10px 0;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);
            z-index: 1000;
        }

        .nav-item {
            text-align: center;
            color: #888;
            font-size: 0.75rem;
            cursor: pointer;
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-item.active {
            color: #ffd700;
        }

        .nav-item:hover {
            color: #ffd700;
        }

        .nav-icon {
            font-size: 1.3rem;
            margin-bottom: 4px;
            display: block;
        }

        /* ========== CONTENEDOR DEL MENÚ DESPLEGABLE ========== */
        .dropdown-container {
            position: relative;
        }

        .nav-link-dropdown {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #888;
            font-size: 0.75rem;
            text-decoration: none;
            transition: color 0.2s;
            cursor: pointer;
        }

        .nav-link-dropdown:hover,
        .dropdown-container.active .nav-link-dropdown {
            color: #ffd700;
        }

        /* ========== SUBMENÚ ========== */
        .submenu {
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-bottom: 10px;
            background: #1e1e2f;
            border: 2px solid #ffd700;
            border-radius: 12px;
            min-width: 180px;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);
            display: none;
            /* Oculto por defecto */
            z-index: 1000;
        }

        .submenu-item {
            display: block;
            padding: 12px 16px;
            color: #ccc;
            text-decoration: none;
            font-size: 0.9rem;
            border-bottom: 1px solid #333;
            transition: all 0.2s;
        }

        .submenu-item:last-child {
            border-bottom: none;
        }

        .submenu-item:hover {
            background: rgba(255, 215, 0, 0.1);
            color: #ffd700;
            padding-left: 20px;
        }

        /* Clase para mostrar el submenú */
        .submenu.mostrar {
            display: block;
        }

        .copy-right {
            color: #ccc;
            font-size: 0.7rem;
            margin-top: 15px;
            text-align: center;
        }
    </style>

    <div class="container">
        <section class="section top-section">
            <div class="content-container">
                <div class="content-center">
                    <h1>Gestión de Clientes</h1>
                    <p>Buscar y gestionar clientes</p>
                </div>
            </div>
        </section>
        <div class="header">
            {{-- <h1>👤 Gestión de Clientes</h1> --}}
            <button type="button" class="btn btn-success" id="btnNuevo">+ Nuevo Cliente</button>
        </div>

        @if (session('mensaje'))
            <div class="alert">{{ session('mensaje') }}</div>
        @endif

        <div class="card">
            @if ($clientes->isEmpty())
                <p style="padding: 40px; text-align:center; color:#666;">Aún no hay clientes registrados.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Nombres</th>
                            <th>DNI</th>
                            {{-- <th>Teléfono</th> --}}
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clientes as $cli)
                            <tr>
                                <td>{{ $cli->nombres }}</td>
                                <td>{{ $cli->dni }}</td>
                                {{-- <td>{{ $cli->telefono }}</td> --}}
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary"
                                        onclick="editarCliente({{ $cli->id }}, '{{ $cli->nombres }}', '{{ $cli->dni }}', '{{ $cli->telefono }}')">
                                        Editar
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <!-- ========== MODAL ========== -->
    <div id="miModal" class="modal-fondo">
        <div class="modal-caja">
            <h3 id="tituloModal">Nuevo</h3>

            <form id="formCliente" method="POST" action="{{ route('clientes.store') }}">
                @csrf
                <input type="hidden" name="_method" id="campoMetodo" value="POST">

                <div class="form-group">
                    <label>Nombres</label>
                    <input type="text" name="nombres" id="campoNombres" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>DNI</label>
                    <input type="text" name="dni" id="campoDni" class="form-input" required maxlength="12">
                </div>

                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" id="campoTelefono" class="form-input" required maxlength="20">
                </div>


                <div class="botones">
                    <button type="button" class="btn btn-gris" id="btnCerrar">Cancelar</button>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MENÚ INFERIOR VINCULADO A TUS RUTAS --}}
    <nav class="nav-bottom">
        <a href="{{ route('home') }}" class="nav-item">
            <span class="nav-icon">🏠</span>
            Home
        </a>

        @can('ver compras')
            <div class="nav-item dropdown-container">
                <a href="javascript:void(1)" class="nav-link-dropdown" id="menuCompras">
                    <span class="nav-icon">📁</span> Compras +
                </a>
                {{-- SUBMENÚ --}}
                <div class="submenu" id="submenuCompras">
                    <a href="{{ route('calculadora') }}" class="submenu-item">
                        Nueva Compra Regular
                    </a>
                    <a href="{{ route('compras.index') }}" class="submenu-item">
                        Mis Compras Regular
                    </a>
                    <a href="{{ route('entregas.index') }}" class="submenu-item">
                        Mis Entregas
                    </a>
                </div>
            </div>
        @endcan

        @can('ver analisis')
            {{-- 🔽 ANÁLISIS CON SUBMENÚ --}}
            <div class="nav-item dropdown-container">
                <a href="javascript:void(0)" class="nav-link-dropdown" id="menuAnalisis">
                    <span class="nav-icon">📁</span> Análisis +
                </a>
                {{-- SUBMENÚ --}}
                <div class="submenu" id="submenuAnalisis">
                    <a href="{{ route('compra_mayors.crear') }}" class="submenu-item">
                        🛒 Nueva Compra Analizado
                    </a>
                    <a href="{{ route('compra_mayors.index') }}" class="submenu-item">
                        📋 Mis Compras Analizado
                    </a>
                </div>
            </div>
        @endcan

        <a href="{{ route('clientes.index') }}" class="nav-item {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> Clientes
        </a>
    </nav>

    <script>
        const modal = document.getElementById('miModal');
        const form = document.getElementById('formCliente');
        const titulo = document.getElementById('tituloModal');
        const metodo = document.getElementById('campoMetodo');
        const urlBase = '{{ route('clientes.store') }}';

        // Abrir para NUEVO
        document.getElementById('btnNuevo').addEventListener('click', function() {
            form.reset();
            form.action = urlBase;
            metodo.value = 'POST';
            titulo.textContent = 'Nuevo';
            modal.classList.add('activo');
        });

        // Abrir para EDITAR
        function editarCliente(id, nombres, dni, telefono) {
            form.reset();
            form.action = urlBase.replace('/clientes', '/clientes/' + id);
            metodo.value = 'PUT';
            titulo.textContent = 'Editar Cliente';

            document.getElementById('campoNombres').value = nombres;
            document.getElementById('campoDni').value = dni;
            document.getElementById('campoTelefono').value = telefono;

            modal.classList.add('activo');
        }

        // Cerrar
        document.getElementById('btnCerrar').addEventListener('click', function() {
            modal.classList.remove('activo');
        });

        // Cerrar al hacer clic fuera
        modal.addEventListener('click', function(e) {
            if (e.target === modal) modal.classList.remove('activo');
        });

        // Cerrar con ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') modal.classList.remove('activo');
        });
        // ==============================================
        // 🔽 MOSTRAR/OCULTAR SUBMENÚ DE ANÁLISIS
        // ==============================================

        const enlaceAnalisis = document.getElementById('menuAnalisis');
        const submenuAnalisis = document.getElementById('submenuAnalisis');
        const enlaceCompras = document.getElementById('menuCompras');
        const submenuCompras = document.getElementById('submenuCompras');
        enlaceAnalisis?.addEventListener('click', e => {
            e.preventDefault();
            submenuAnalisis?.classList.toggle('mostrar');
        });
        document.addEventListener('click', e => {
            if (enlaceAnalisis && submenuAnalisis &&
                !enlaceAnalisis.contains(e.target) && !submenuAnalisis.contains(e.target)) {
                submenuAnalisis.classList.remove('mostrar');
            }
        });
        enlaceCompras?.addEventListener('click', e => {
            e.preventDefault();
            submenuCompras?.classList.toggle('mostrar');
        });
        document.addEventListener('click', e => {
            if (enlaceCompras && submenuCompras &&
                !enlaceCompras.contains(e.target) && !submenuCompras.contains(e.target)) {
                submenuCompras.classList.remove('mostrar');
            }
        });

        // Cerrar si se hace clic fuera
        document.addEventListener('click', function(e) {
            if (!enlaceAnalisis.contains(e.target) && !submenuAnalisis.contains(e.target)) {
                submenuAnalisis.classList.remove('mostrar');
            }
        });
    </script>
@endsection

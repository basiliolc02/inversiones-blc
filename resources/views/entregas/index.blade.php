@extends('layouts.app')

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            border: none;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #0B1F3A 0%, #1E3A8A 100%);
            min-height: 100vh;
            padding: 60px 0 100px;
            font-size: 14px;
            font-family: 'Raleway', sans-serif;
            color: #fff;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        h1 {
            color: #ffd700;
            font-size: 24px;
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
            transition: all 0.2s ease;
        }

        .btn-success {
            background: #22C55E;
            color: white;
        }

        .btn-success:hover {
            background: #16a34a;
        }

        .btn-editar {
            background: #ffd700;
            color: rgb(86, 62, 19);
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-finalizar {
            background: #2563EB;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-ver {
            background: #16a34a;
            color: rgb(26, 64, 11);
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .card {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 18px;
            margin-bottom: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 215, 0, 0.15);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            border-color: rgba(34, 197, 94, 0.4);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .card-id {
            font-weight: bold;
            color: #ffd700;
            font-size: 16px;
        }

        .card-body {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 5px 10px;
            font-size: 0.9rem;
        }

        .card-row {}

        .card-row,
        .first-child {
            color: #9ca3af;
            font-size: 0.8rem;
        }

        .card-row,
        .last-child {
            color: #fff;
            font-weight: 500;
        }

        .importe {
            color: #4ade80;
            font-weight: bold;
        }

        .etiqueta {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .et-entregado {
            background: #166534;
            color: #BBF7D0;
        }

        .alert {
            background: #166534;
            color: #BBF7D0;
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .sin-datos {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 50px 30px;
            text-align: center;
            color: #6b7280;
        }

        .paginacion {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .paginacion a,
        .paginacion span {
            padding: 8px 14px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
            color: #ccc;
            text-decoration: none;
        }

        .paginacion span.activo {
            background: #ffd700;
            color: #000;
            font-weight: bold;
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
    </style>

    <div class="container">
        <div class="header">
            <h1>📦 Mis Entregas</h1>
            <span style="font-size: 0.9rem; color: #9ca3af;">Total: {{ $entregas->total() }}</span>
        </div>

        @if (session('mensaje'))
            <div class="alert">
                {{ session('mensaje') }}
            </div>
        @endif
        @can('ver entrega')
        @if ($entregas->isEmpty())
            <div class="sin-datos">
                <div style="font-size: 48px; margin-bottom: 15px;">📦</div>
                <h3 style="color: #9ca3af; margin-bottom: 8px;">No hay entregas registradas</h3>
                <p style="font-size: 0.9rem;">Selecciona compras y haz clic en "Entregar" en Mis Compras para crear tu
                    primera entrega</p>
            </div>
        @else
            @foreach ($entregas as $entrega)
               
                    <div class="card">
                        <div class="card-header">
                            <span class="card-id">Entrega #{{ $entrega->id }}</span>
                            <span class="etiqueta et-entregado">{{ ucfirst($entrega->estado) }}</span>
                        </div>

                        <div class="card-body">
                            <div class="card-row">
                                <span class="first-child">Fecha:</span>
                                <span
                                    class="last-child">{{ \Carbon\Carbon::parse($entrega->fecha_abierta)->format('d/m/Y') }}</span><br>
                                <span class="first-child">Compras(s):</span>
                                <span class="last-child">{{ $entrega->compras->count() }}</span>
                            </div>
                            <div class="card-row">
                                <span class="first-child">Peso E:</span>
                                <span class="last-child">{{ number_format($entrega->pesoE ?? 0, 2) }}</span><br>
                                <span class="first-child">Peso F:</span>
                                <span class="last-child">{{ number_format($entrega->pesoF ?? 0, 2) }}</span>

                            </div>
                            <div class="card-row">
                                <span class="first-child">Invers.:</span>
                                <span class="ast-child importe">S/. {{ number_format($entrega->inversion, 2) }}</span><br>
                                <span class="first-child">Venta:</span>
                                <span class="ast-child">S/. {{ number_format($entrega->venta, 2) }}</span>
                            </div>
                            <div class="card-row">
                                <span class="first-child">Ganancia.:</span>
                                {{--
                            <span class="ast-child importe">S/. {{ number_format($entrega->ganancia, 2) }}</span><br>
                            --}}
                                <span class="ast-child"
                                    style="color: {{ $entrega->ganancia <= 0 ? '#ff3737' : '#4ade80' }}; font-weight: bold;">
                                    S/. {{ number_format($entrega->ganancia, 2) }}
                                </span>
                                <span class="first-child">Ley:</span>
                                <span class="last-child">{{ $entrega->ley ?? 0 }}</span>
                            </div>
                            @if ($entrega->obs)
                                <div class="card-row" style="grid-column: span 2;">
                                    <span class="first-child">📝 Notas:</span>
                                    <span class="last-child"
                                        style="font-style: italic; color: #9ca3af;">{{ Str::limit($entrega->obs, 30) }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="card-btn">
                            <div class="card-row" style="grid-column: span 2;">
                                <!-- Contenedor FLEX → pone los botones en fila -->
                                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 12px;">
                                    <a href="{{ route('entregas.ver', $entrega) }}" class="btn-ver">Ver Detalle</a>
                                    <a href="#"
                                        onclick="editarCompra({{ $entrega->id }}, '{{ $entrega->pesoF }}', '{{ $entrega->ley }}','{{ $entrega->venta }}')"
                                        class="btn-editar">Editar</a>
                                
                                    @if ($entrega->estado !== 'finalizado')
                                        @if ($entrega->venta > 0)
                                            <form action="{{ route('entregas.finalizar', $entrega) }}" method="POST"
                                                style="display: inline;"
                                                onsubmit="return confirm('¿Seguro deseas finalizar esta entrega? Esta acción cerrará todas sus compras asociadas.');">
                                                @csrf
                                                <button type="submit" class="btn-finalizar">Finalizar</button>
                                            </form>
                                        @else
                                            <button type="button" class="btn-finalizar" disabled
                                                style="opacity: 0.5; cursor: not-allowed;" title="Registra una venta primero">
                                                Finalizar
                                            </button>
                                        @endif
                                    @else
                                        <span style="color: #22c55e; font-weight: 600;">✅ Finalizado</span>
                                    @endif


                                </div>
                            </div>
                        </div>
                    </div>
               
            @endforeach

            {{-- PAGINACIÓN --}}
            <div class="paginacion">
                {{ $entregas->links() }}
            </div>
        @endif
        @endcan
    </div>

    {{-- MENÚ INFERIOR --}}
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

    <!-- ========== MODAL ========== -->
    <div id="miModal" class="modal-fondo">
        <div class="modal-caja">
            <h3 id="tituloModal" style="color: #1E3A8A">Nuevo</h3>

            <form id="formCliente" method="POST" action="{{ route('entregas.store') }}">
                @csrf
                <input type="hidden" name="_method" id="campoMetodo" value="POST">

                <div class="form-group">
                    <label style="color: #1E3A8A">Peso Final</label>
                    <input type="text" name="pesoF" id="pesoF" class="form-input" required maxlength="12">
                </div>
                <div class="form-group">
                    <label style="color: #1E3A8A">Ley</label>
                    <input type="text" name="ley" id="ley" class="form-input" required>
                </div>
                <div class="form-group">
                    <label style="color: #1E3A8A">Venta</label>
                    <input type="text" name="venta" id="venta" class="form-input" required>
                </div>
                <div class="botones">
                    <button type="button" class="btn btn-gris" id="btnCerrar">Cancelar</button>
                    @can('editar compras')
                    <button type="submit" class="btn btn-success">Guardar</button>
                    @endcan
                </div>
            </form>
        </div>
    </div>
    <script>
        //------------------------------------------------------------
        // MODAL Y SUBMENUS 
        //------------------------------------------------------------
        const modal = document.getElementById('miModal');
        const form = document.getElementById('formCliente');
        const titulo = document.getElementById('tituloModal');
        const metodo = document.getElementById('campoMetodo');
        const urlBase = '{{ route('entregas.store') }}';
        const enlaceAnalisis = document.getElementById('menuAnalisis');
        const submenuAnalisis = document.getElementById('submenuAnalisis');
        const enlaceCompras = document.getElementById('menuCompras');
        const submenuCompras = document.getElementById('submenuCompras');


        window.editarCompra = function(id, pesoF, ley, venta) {
            form.reset();
            form.action = urlBase.replace('/entregas', '/entregas/' + id);
            metodo.value = 'PUT';
            titulo.textContent = 'Editar entrega';
            document.getElementById('pesoF').value = pesoF;
            document.getElementById('ley').value = ley;
            document.getElementById('venta').value = venta;
            modal.classList.add('activo');
        };

        document.getElementById('btnCerrar')?.addEventListener('click', () => modal.classList.remove('activo'));
        modal?.addEventListener('click', e => e.target === modal && modal.classList.remove('activo'));
        document.addEventListener('keydown', e => e.key === 'Escape' && modal?.classList.remove('activo'));

        enlaceAnalisis?.addEventListener('click', e => {
            e.preventDefault();
            e.stopPropagation();
            submenuAnalisis?.classList.toggle('mostrar');
            submenuCompras?.classList.remove('mostrar');
        });
        enlaceCompras?.addEventListener('click', e => {
            e.preventDefault();
            e.stopPropagation();
            submenuCompras?.classList.toggle('mostrar');
            submenuAnalisis?.classList.remove('mostrar');
        });
        document.addEventListener('click', () => {
            submenuAnalisis?.classList.remove('mostrar');
            submenuCompras?.classList.remove('mostrar');
        });
        submenuAnalisis?.addEventListener('click', e => e.stopPropagation());
        submenuCompras?.addEventListener('click', e => e.stopPropagation());
    </script>
 
@endsection

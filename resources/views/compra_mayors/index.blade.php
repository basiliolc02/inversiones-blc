@extends('layouts.app')


@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Raleway:wght@700;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            border: none;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            font-size: 14px;
            font-family: 'Raleway', sans-serif;
            padding: 60px 0 100px;
            min-height: 100vh;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .botones {
            margin-top: 5px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-logout {
            background: transparent;
            border: 1px solid #ff6b6b;
            color: #ff6b6b;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: #ff6b6b;
            color: #fff;
        }

        .card-abierta {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            position: relative;
            isolation: isolate;
        }

        .card-abierta::before {
            content: '';
            position: absolute;
            inset: -0.5px;
            border-radius: inherit;
            background: linear-gradient(71deg, #e09b05, #5d4f00, #ffd700);
            z-index: -2;
        }

        .card-abierta::after {
            content: '';
            position: absolute;
            inset: 0.5px;
            border-radius: inherit;
            background: #1e1e2f;
            z-index: -1;
        }

        .card-cerrada {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            position: relative;
            isolation: isolate;
        }

        .card-cerrada::before {
            content: '';
            position: absolute;
            inset: -0.5px;
            border-radius: inherit;
            background: linear-gradient(71deg, #06dad6, #024f4e, #4cf643);
            z-index: -2;
        }

        .card-cerrada::after {
            content: '';
            position: absolute;
            inset: 0.5px;
            border-radius: inherit;
            background: #1e1e2f;
            z-index: -1;
        }

        .buscador {
            background: #2a2a3c;
            border: 2px solid #ffd700;
            border-radius: 12px;
            padding: 12px 15px;
            width: 100%;
            max-width: 500px;
            color: #fff;
            font-size: 1rem;
        }

        .boton-ver {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid #ffd700;
            background: transparent;
            color: #ffd700;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .boton-ver:hover {
            background: rgba(255, 215, 0, 0.1);
        }

        .boton-comprobante {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid #00ff88;
            background: transparent;
            color: #00ff88;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .boton-comprobante:hover {
            background: rgba(0, 255, 136, 0.1);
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

        /* navigacion */
        /*
                    .nav-bottom {
                        position: fixed;
                        bottom: 0;
                        left: 50%;
                        transform: translateX(-50%);
                        width: 100%;
                        max-width: 720px;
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
                        text-decoration: none;
                        transition: color 0.2s;
                    }

                    .nav-item:hover,
                    .nav-item.active {
                        color: #ffd700;
                    }

                    .nav-icon {
                        font-size: 1.3rem;
                        margin-bottom: 4px;
                        display: block;
                    }
                    /* sub menu */
        /*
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
                        cursor: pointer;
                    }

                    .nav-link-dropdown:hover {
                        color: #ffd700;
                    }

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
                        z-index: 1000;
                    }

                    .submenu.mostrar {
                        display: block;
                    }

                    .submenu-item {
                        display: block;
                        padding: 12px 16px;
                        color: #ccc;
                        text-decoration: none;
                        border-bottom: 1px solid #333;
                    }

                    .submenu-item:last-child {
                        border-bottom: none;
                    }

                    .submenu-item:hover {
                        background: rgba(255, 215, 0, 0.1);
                        color: #ffd700;
                    }
            */



        /* ========== PAGINACIÓN ========== */
        .paginacion {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin: 20px 0 30px;
            flex-wrap: wrap;
        }

        .pag-btn {
            padding: 8px 14px;
            background: #2a2a3c;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .pag-btn:hover:not(.deshabilitado) {
            background: #ffd700;
            color: #000;
            font-weight: bold;
        }

        .pag-btn.activo {
            background: #ffd700;
            color: #000;
            font-weight: bold;
        }

        .pag-btn.deshabilitado {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .pag-info {
            color: #888;
            font-size: 0.85rem;
        }

        .cargando {
            color: #ffd700;
            padding: 15px;
            text-align: center;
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
                    <h1>Mis Compras</h1>
                    <p>Buscar y gestionar compras</p>
                </div>
            </div>
        </section>

        {{-- BUSCADOR --}}
        <div style="margin-bottom: 25px; display: flex; align-items: center; flex-wrap: wrap;">
            <input type="text" id="buscar_input" class="buscador" placeholder="🔍 Buscar por nombre de cliente..."
                value="{{ $buscar }}" autocomplete="off">
            <a href="javascript:void(0)" id="btn_limpiar"
                style="color:#ff6b6b; margin-left:15px; text-decoration:none; font-weight:bold; display:none;">
                ✕ Limpiar
            </a>
        </div>

        <p id="estado_busqueda" style="color:#ccc; margin-bottom:15px; display:none;"></p>

        {{-- ABIERTAS --}}
        <h2 style="color: #ffd700; font-size: 1.1rem; margin-bottom: 10px;">
            🔴 ABIERTAS ({{ $comprasAbiertas->total() }})
        </h2>
        @can('editar analisis')
            <div id="lista_abiertas">
                @forelse ($comprasAbiertas as $c)
                    <div class="card-abierta">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                            <div>
                                <strong style="color:#fff;">ID: {{ $c->id }}</strong> —
                                <span style="color:#ccc;">{{ $c->fecha_operacion }}</span><br>
                                <span style="color:#ffd700; font-weight:bold;">
                                    {{ $c->cliente->nombres ?? 'Cliente no asignado' }}
                                </span>
                            </div>
                            <div style="text-align:right;">
                                <span style="color:#ccc;">Adelanto: S/. {{ number_format($c->monto_adelanto, 2) }}</span><br>
                                <a href="{{ route('compra_mayors.ver', $c) }}" class="boton-ver">Ver / Cerrar</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color:#888; padding: 15px;">No hay compras abiertas</p>
                @endforelse
            </div>
        @endcan
        {{-- Paginación Abiertas --}}
        @if ($comprasAbiertas->hasPages())
            <div class="paginacion">
                @if ($comprasAbiertas->onFirstPage())
                    <span class="pag-btn deshabilitado">← Anterior</span>
                @else
                    <a href="{{ $comprasAbiertas->previousPageUrl() }}" class="pag-btn">← Anterior</a>
                @endif

                <span class="pag-info">
                    Pág {{ $comprasAbiertas->currentPage() }} de {{ $comprasAbiertas->lastPage() }}
                    ({{ $comprasAbiertas->total() }} registros)
                </span>

                @if ($comprasAbiertas->hasMorePages())
                    <a href="{{ $comprasAbiertas->nextPageUrl() }}" class="pag-btn">Siguiente →</a>
                @else
                    <span class="pag-btn deshabilitado">Siguiente →</span>
                @endif
            </div>
        @endif

        {{-- CERRADAS --}}
        <h2 style="color: #00ff88; font-size: 1.1rem; margin: 30px 0 10px;">
            ✅ CERRADAS ({{ $comprasCerradas->total() }})
        </h2>
        <div id="lista_cerradas">
            @forelse ($comprasCerradas as $c)
                <div class="card-cerrada">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <strong style="color:#fff;">ID: {{ $c->id }}</strong> —
                            <span style="color:#ccc;">{{ $c->fecha_operacion }}</span><br>
                            <span style="color:#00ff88; font-weight:bold;">
                                {{ $c->cliente->nombres ?? 'Cliente no asignado' }}
                            </span>
                        </div>
                        <div style="text-align:right;">
                            <span style="color:#ccc;">Saldo: S/. {{ number_format($c->monto_saldo, 2) }}</span><br>
                            <a href="{{ route('compra_mayors.comprobante', $c) }}" target="_blank"
                                class="boton-comprobante">
                                Comprobante
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p style="color:#888; padding: 15px;">Aún no hay compras cerradas</p>
            @endforelse
        </div>

        {{-- Paginación Cerradas --}}
        @if ($comprasCerradas->hasPages())
            <div class="paginacion">
                @if ($comprasCerradas->onFirstPage())
                    <span class="pag-btn deshabilitado">← Anterior</span>
                @else
                    <a href="{{ $comprasCerradas->previousPageUrl() }}" class="pag-btn">← Anterior</a>
                @endif

                <span class="pag-info">
                    Pág {{ $comprasCerradas->currentPage() }} de {{ $comprasCerradas->lastPage() }}
                    ({{ $comprasCerradas->total() }} registros)
                </span>

                @if ($comprasCerradas->hasMorePages())
                    <a href="{{ $comprasCerradas->nextPageUrl() }}" class="pag-btn">Siguiente →</a>
                @else
                    <span class="pag-btn deshabilitado">Siguiente →</span>
                @endif
            </div>
        @endif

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

            <a href="{{ route('clientes.index') }}"
                class="nav-item {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <span class="nav-icon">👤</span> Clientes
            </a>
        </nav>

    </div>

    <script>
        const buscarInput = document.getElementById('buscar_input');
        const btnLimpiar = document.getElementById('btn_limpiar');
        const estadoBusqueda = document.getElementById('estado_busqueda');
        const listaAbiertas = document.getElementById('lista_abiertas');
        const listaCerradas = document.getElementById('lista_cerradas');
        let temporizador;

        buscarInput.addEventListener('input', () => {
            clearTimeout(temporizador);
            const valor = buscarInput.value.trim();
            btnLimpiar.style.display = valor ? 'inline' : 'none';
            temporizador = setTimeout(() => {
                if (valor) {
                    window.location.href =
                        `{{ route('compra_mayors.index') }}?buscar=${encodeURIComponent(valor)}`;
                } else {
                    window.location.href = `{{ route('compra_mayors.index') }}`;
                }
            }, 500);
        });

        btnLimpiar.addEventListener('click', () => {
            buscarInput.value = '';
            window.location.href = `{{ route('compra_mayors.index') }}`;
        });




        // ==============================================
        // 🔽 MOSTRAR/OCULTAR SUBMENÚ DE ANÁLISIS
        // ==============================================
        const enlaceAnalisis = document.getElementById('menuAnalisis');
        const submenuAnalisis = document.getElementById('submenuAnalisis');

        if (enlaceAnalisis && submenuAnalisis) {
            enlaceAnalisis.addEventListener('click', function(e) {
                e.preventDefault();
                submenuAnalisis.classList.toggle('mostrar');
            });

            document.addEventListener('click', function(e) {
                if (!enlaceAnalisis.contains(e.target) && !submenuAnalisis.contains(e.target)) {
                    submenuAnalisis.classList.remove('mostrar');
                }
            });
        }
        // ==============================================
        // 🔽 MOSTRAR/OCULTAR SUBMENÚ DE CALCULAR +
        //* ==============================================
        const enlaceCompras = document.getElementById('menuCompras');
        const submenuCompras = document.getElementById('submenuCompras');

        if (enlaceCompras && submenuCompras) {
            enlaceCompras.addEventListener('click', function(e) {
                e.preventDefault();
                submenuCompras.classList.toggle('mostrar');
            });

            // Cerrar si se hace clic fuera
            document.addEventListener('click', function(e) {
                if (!enlaceCompras.contains(e.target) && !submenuCompras.contains(e.target)) {
                    submenuCompras.classList.remove('mostrar');
                }
            });
        }
    </script>
@endsection

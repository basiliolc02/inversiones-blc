<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compra #{{ $compra->id }} - BUY BLC</title>
    <style>
        @import url('https://fonts.googleapis.com/css?family=Raleway:700,900');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            padding: 30px 20px;
            color: #fff;
            font-family: system-ui, sans-serif;
        }

        .contenedor {
            max-width: 700px;
            margin: 0 auto;
        }

        h1 {
            color: #ffd700;
            margin-bottom: 20px;
            font-family: 'Raleway', sans-serif;
        }

        .tarjeta {
            background: #1e1e2f;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .grupo {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #ccc;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 2px solid #3da077;
            background: #2a2a3c;
            color: #fff;
            font-size: 1rem;
        }

        .fila {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .fila .grupo {
            flex: 1;
            min-width: 200px;
        }

        .dato {
            padding: 10px 0;
            border-bottom: 1px solid #333;
            font-size: 0.95rem;
        }

        .dato span {
            color: #888;
            display: inline-block;
            width: 140px;
        }

        .alerta {
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .exito {
            background: rgba(61, 160, 119, 0.2);
            border-left: 4px solid #3da077;
        }

        .error {
            background: rgba(255, 107, 107, 0.2);
            border-left: 4px solid #ff6b6b;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            border: none;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: scale(1.03);
        }

        .btn-volver {
            background: transparent;
            border: 2px solid #ffd700;
            color: #ffd700;
            margin-right: 10px;
        }

        .btn-cerrar {
            background: #3da077;
            color: #fff;
        }

        .btn-imprimir {
            background: #ffd700;
            color: #000;
            margin-left: 10px;
        }

        .deshabilitado {
            opacity: 0.6;
            cursor: not-allowed;
            pointer-events: none;
        }

        .total-final {
            font-size: 1.4rem;
            font-weight: bold;
            color: #3da077;
            margin-top: 15px;
            padding: 15px;
            background: rgba(61, 160, 119, 0.1);
            border-radius: 10px;
        }

        .titulo-seccion {
            color: #ffd700;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .titulo-cierre {
            color: #ff6b6b;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .titulo-cerrada {
            color: #3da077;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .acciones {
            margin-top: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        @media print {
            body {
                background: #fff;
                color: #000;
                padding: 0;
            }

            .no-imprimir {
                display: none !important;
            }

            .tarjeta {
                box-shadow: none;
                border: 1px solid #ddd;
                background: #fff;
                color: #000;
            }

            .dato {
                border-bottom: 1px solid #eee;
            }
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
</head>

<body>
    <div class="contenedor">
        <h1>Compra #{{ $compra->id }}</h1>

        {{-- Mensajes --}}
        @if (session('mensaje'))
            <div class="alerta exito no-imprimir">{{ session('mensaje') }}</div>
        @endif
        @if (session('error'))
            <div class="alerta error no-imprimir">{{ session('error') }}</div>
        @endif

        {{-- DATOS GENERALES --}}
        @can('ver compras')
            <div class="tarjeta">
                <h3 class="titulo-seccion">📋 Datos de la Compra</h3>
                <div class="dato"><span>Cliente:</span> {{ $compra->cliente->nombre ?? '—' }}</div>
                <div class="dato"><span>DNI:</span> {{ $compra->cliente->dni ?? '—' }}</div>
                <div class="dato"><span>Fecha Apertura:</span>
                    {{ \Carbon\Carbon::parse($compra->fecha_operacion)->format('d/m/Y H:i') }}</div>
                <div class="dato"><span>Onza Inicio:</span> {{ number_format($compra->onza, 2) }}</div>
                <div class="dato"><span>Dólar Inicio:</span> {{ number_format($compra->dolar ?? 0, 2) }}</div>
                <div class="dato"><span>Ley:</span>
                    {{ $compra->ley >= 1 ? number_format($compra->ley, 0) : number_format($compra->ley * 100, 0) }}%</div>
                <div class="dato"><span>Peso:</span> {{ number_format($compra->pesoC, 2) }} gr</div>
                <div class="dato"><span>Estado:</span>
                    <strong style="color: {{ $compra->estado === 'cerrado' ? '#3da077' : '#ffd700' }}">
                        {{ $compra->estado === 'cerrado' ? '✅ CERRADA' : '🟡 ABIERTA' }}
                    </strong>
                </div>
            </div>
        @endcan
        {{-- CIERRE — SOLO SI ESTÁ ABIERTA --}}
        @can('ver compras')
            @if ($compra->estado !== 'cerrado')
                <div class="tarjeta no-imprimir">
                    <h3 class="titulo-cierre">🔒 Cerrar Compra</h3>
                    <form action="{{ route('compras.cerrar', $compra) }}" method="POST">
                        @csrf
                        <div class="fila">
                            <div class="grupo">
                                <label>Valor Onza al Cierre *</label>
                                <input type="number" step="0.01" name="onza_cierre" required placeholder="Ej: 4150.00">
                            </div>
                            <div class="grupo">
                                <label>Valor Dólar al Cierre *</label>
                                <input type="number" step="0.01" name="dolar_cierre" required placeholder="Ej: 3.45">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-cerrar"
                            onclick="return confirm('¿Cerrar esta compra?\nSe recalculará todo con los valores de cierre.\n⚠️ No se podrá modificar después.')">
                            🔒 Confirmar Cierre
                        </button>
                    </form>
                </div>
            @else
                {{-- COMPRA CERRADA — MOSTRAR RESULTADOS FINALES --}}
                <div class="tarjeta">
                    <h3 class="titulo-cerrada">✅ Compra Cerrada</h3>
                    <div class="dato"><span>Fecha Cierre:</span>
                        {{ $compra->fecha_cierre ? \Carbon\Carbon::parse($compra->fecha_cierre)->format('d/m/Y H:i') : '—' }}
                    </div>
                    <div class="dato"><span>Onza Cierre:</span> {{ number_format($compra->onza_cierre ?? 0, 2) }}</div>
                    <div class="dato"><span>Dólar Cierre:</span> {{ number_format($compra->dolar_cierre ?? 0, 2) }}</div>
                    <div class="dato"><span>Precio/Gramo:</span> S/ {{ number_format($compra->precio_gramo, 4) }}</div>

                    <div class="total-final">
                        💰 TOTAL FINAL: S/ {{ number_format($compra->total_compra, 2) }}
                    </div>
                </div>
            @endif
        @endcan
        {{-- BOTONES DE ACCIÓN --}}
        <div class="acciones no-imprimir">
            <a href="{{ route('compras.index') }}" class="btn btn-volver">← Volver a Mis Compras</a>
            @if ($compra->estado === 'cerrado')
                <button class="btn btn-imprimir" onclick="window.print()">🖨️ Imprimir Comprobante</button>
            @endif
        </div>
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
</body>

</html>

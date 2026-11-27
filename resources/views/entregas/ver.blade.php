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

        .card {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .card h3 {
            color: #ffd700;
            font-size: 16px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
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

        .btn-secondary {
            background: #374151;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #4B5563;
        }

        .etiqueta {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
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

        .resumen-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 15px;
        }

        .resumen-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 12px;
        }

        .resumen-label {
            font-size: 0.8rem;
            color: #9ca3af;
            margin-bottom: 5px;
        }

        .resumen-value {
            font-size: 1.1rem;
            font-weight: bold;
            color: #fff;
        }

        .resumen-value.importe {
            color: #4ade80;
            font-size: 1.25rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 12px 10px;
            text-align: right;
            border-bottom: 1px solid rgba(51, 174, 240, 0.2);
        }

        th {
            color: #ffd700;
            background: rgba(51, 174, 240, 0.15);
            font-weight: 600;
            font-size: 0.9rem;
        }

        td {
            color: #e5e7eb;
            font-size: 0.9rem;
        }

        td:first-child,
        th:first-child {
            text-align: left;
        }

        tfoot td {
            font-weight: bold;
            color: #ffd700;
            background: rgba(255, 215, 0, 0.05);
        }

        tfoot td.importe-total {
            color: #4ade80;
            font-size: 1rem;
        }

        .obs-box {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 10px;
            color: #d1d5db;
            font-style: italic;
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
            <h1>📦 Entrega #{{ $entrega->id }}</h1>
            <span class="etiqueta et-entregado">{{ ucfirst($entrega->estado) }}</span>
        </div>

        @if (session('mensaje'))
            <div class="alert">
                {{ session('mensaje') }}
            </div>
        @endif

        {{-- RESUMEN GENERAL --}}
        <div class="card">
            <h3>📋 Resumen de Entrega</h3>

            <div class="resumen-grid">
                <div class="resumen-item">
                    <div class="resumen-label">📅 Fecha de Entrega</div>
                    <div class="resumen-value">{{ \Carbon\Carbon::parse($entrega->fecha_abierta)->format('d/m/Y') }}</div>
                </div>

                <div class="resumen-item">
                    <div class="resumen-label">⚖️ Peso Entregado</div>
                    <div class="resumen-value">{{ number_format($entrega->pesoE ?? 0, 2) }}</div>
                </div>

                <div class="resumen-item">
                    <div class="resumen-label">💰 Inversión Total</div>
                    <div class="resumen-value importe">S/. {{ number_format($entrega->inversion, 2) }}</div>
                </div>

                @if ($entrega->ley)
                    <div class="resumen-item">
                        <div class="resumen-label">✨ Promedio de Ley</div>
                        <div class="resumen-value">{{ number_format($entrega->ley, 4) }}</div>
                    </div>
                @endif

                @if ($entrega->pesoF)
                    <div class="resumen-item">
                        <div class="resumen-label">⚖️ Peso Final</div>
                        <div class="resumen-value">{{ number_format($entrega->pesoF, 2) }}</div>
                    </div>
                @endif

                @if ($entrega->venta)
                    <div class="resumen-item">
                        <div class="resumen-label">💵 Venta</div>
                        <div class="resumen-value importe">S/. {{ number_format($entrega->venta, 2) }}</div>
                    </div>
                @endif

                @if ($entrega->ganancia)
                    <div class="resumen-item">
                        <div class="resumen-label">📈 Ganancia</div>
                        <div class="resumen-value " style="color: {{ $entrega->ganancia <= 0 ? '#ff3737' : '#4ade80' }}; font-weight: bold;">S/. {{ number_format($entrega->ganancia, 2) }}</div>
                    </div>
                @endif

                @if ($entrega->fecha_cierre)
                    <div class="resumen-item">
                        <div class="resumen-label">📅 Fecha de Cierre</div>
                        <div class="resumen-value">{{ \Carbon\Carbon::parse($entrega->fecha_cierre)->format('d/m/Y') }}
                        </div>
                    </div>
                @endif
            </div>

            @if ($entrega->obs)
                <div style="margin-top: 20px;">
                    <h4 style="color: #ffd700; font-size: 14px; margin-bottom: 8px;">📝 Observaciones</h4>
                    <div class="obs-box">{{ $entrega->obs }}</div>
                </div>
            @endif
        </div>

        {{-- LISTADO DE COMPRAS INCLUIDAS --}}
        <div class="card">
            <h3>🛒 Compras Incluidas ({{ $entrega->compras->count() }})</h3>

            @if ($entrega->compras->isEmpty())
                <div class="sin-datos">
                    📋 No hay compras asociadas a esta entrega
                </div>
            @else
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th style="text-align: left;">ID</th>
                                <th style="text-align: left;">Cliente</th>
                                <th>Fecha</th>
                                <th>Peso C</th>
                                <th>Peso R</th>
                                <th>Precio G.</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($entrega->compras as $compra)
                                <tr>
                                    <td style="text-align: left; font-weight: bold;">#{{ $compra->id }}</td>
                                    <td style="text-align: left;">{{ $compra->cliente->nombres ?? 'Sin cliente' }}</td>
                                    <td>{{ $compra->fecha_operacion->format('d/m/Y') }}</td>
                                    <td>{{ number_format($compra->pesoC, 2) }}</td>
                                    <td>{{ number_format($compra->pesoR, 2) }}</td>
                                    <td>{{ number_format($compra->precio_gramo, 2) }}</td>
                                    <td style="font-weight: bold; color: #4ade80;">S/.
                                        {{ number_format($compra->total_compra, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6" style="text-align: left;">TOTALES</td>
                                <td class="importe-total">
                                    S/. {{ number_format($entrega->inversion, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

        {{-- BOTÓN VOLVER --}}
        <div style="margin: 25px 0 40px 0;">
            <a href="{{ route('entregas.index') }}" class="btn btn-secondary">← Volver a Lista de Entregas</a>
        </div>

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

        <a href="{{ route('clientes.index') }}"
            class="nav-item {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> Clientes
        </a>
    </nav>

@endsection

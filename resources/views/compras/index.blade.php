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
            margin-bottom: 30px;
        }

        h1 {
            color: #FFFFFF;
            font-size: 28px;
        }

        .card {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 5px;
            margin-bottom: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(1, 251, 1, 0.901);
            overflow: hidden;
        }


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

        .boton-ver {
            display: inline-block;
            padding: 4px 6px;
            border: 1px solid #ffd700;
            background: transparent;
            color: #ffd700;
            font-weight: bold;
            font-size: 0.8rem;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .alert {
            background: #166534;
            color: #BBF7D0;
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 8px;
            text-align: right;
            border: 1px solid #33aef054;
            /*border-bottom: 1px solid #333;*/
        }

        th {
            color: #ffd700;
            background: #33aef054;
        }

        /*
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
                                                                                                                                                                */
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

        /* ========== PAGINACIÓN PERSONALIZADA ========== */
        .paginacion-personalizada {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .paginacion-personalizada a,
        .paginacion-personalizada span {
            padding: 8px 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(51, 174, 240, 0.3);
            border-radius: 6px;
            color: #ccc;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .paginacion-personalizada a:hover {
            background: rgba(51, 174, 240, 0.15);
            border-color: #33aef0;
            color: #fff;
        }

        .paginacion-personalizada span.activo {
            background: #33aef0;
            border-color: #33aef0;
            color: #fff;
            font-weight: bold;
        }

        .paginacion-personalizada span.deshabilitado {
            opacity: 0.4;
            cursor: not-allowed;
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="seleccionadosA" content="{{ json_encode($seleccionadosA ?? []) }}">
    <meta name="seleccionadosE" content="{{ json_encode($seleccionadosE ?? []) }}">

    <div class="container">
        <section class="section top-section">
            <div class="content-container">
                <div class="content-center">
                    <h1>Mis Compras Regular</h1>
                    <p>Buscar y gestionar compras Regular</p>
                </div>
            </div>
        </section>

        {{-- VIGENTES --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0 10px 0;">
            <h2 style="color: #ffd700; font-size: 1.1rem; margin: 0;">
                🟢 VIGENTE ({{ $comprasA->total() }})
            </h2>
            <div style="align-items: right;">
                <span id="contador-seleccionA" style="color: #ffd700; font-size: 1rem;">
                </span>
                <button type="button" id="btnLimpiarA" class="btn"
                    style="background:#6b7280; color:#fff; padding:4px 10px; border-radius:6px; margin-right:8px;">
                    Limpiar
                </button>

            </div>
        </div>


        @if (session('mensajeEditar'))
            <div class="alert">{{ session('mensajeEditar') }}</div>
        @endif

        <div class="card">
            @if ($comprasA->isEmpty())
                <p style="padding: 40px; text-align:center; color:#666;">Aún no hay compras registrados.</p>
            @else
                <!-- Contenedor con desplazamiento -->
                @can('ver compras')
                    <div style="overflow-x: auto; overflow-y: auto; max-width: 100%; max-height: 600px; margin: 0 auto;">
                        <table
                            style="width: 100%; min-width: 600px; border-collapse: collapse;  border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.1);">
                            <thead>
                                <tr>
                                    <th>Precio G.</th>
                                    <th>Total</th>
                                    <th>Peso C</th>
                                    <th>Peso R</th>
                                    <th>Acción</th>
                                    <th style="width: 50px; text-align: center;">
                                        <input type="checkbox" id="seleccionarTodoA" style="cursor: pointer;">
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($comprasA as $a)
                                    <tr style="border-bottom: 1px solid #eee; transition: background 0.2s;">

                                        <td>
                                            {{ number_format($a->precio_gramo, 2, ',', '.') }}</td>
                                        <td>S/
                                            {{ number_format($a->total_compra, 2, ',', '.') }}</td>
                                        <td>{{ number_format($a->pesoC, 2, ',', '.') }}</td>
                                        <td>
                                            {{ $a->pesoR ? number_format($a->pesoR, 2, ',', '.') : '—' }}</td>
                                        <td>
                                            <div style="text-align:right;">
                                                <a href="#"
                                                    onclick="editarCompra({{ $a->id }}, '{{ $a->pesoC }}', '{{ $a->pesoR }}')"
                                                    class="boton-ver">Editar</a>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <input type="checkbox" class="fila-checkboxA" value="{{ $a->id }}"
                                                style="cursor: pointer; width: 18px; height: 18px;"
                                                {{ empty($a->pesoR) ? 'disabled' : '' }}>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="padding: 40px; text-align: center; color: #888;">
                                            📋 No hay compras registradas
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr style="background: #f3f4f6; font-weight: bold; border-top: 2px solid #ddd;">
                                    <td style="padding: 14px 12px; color: #b45309;">
                                        {{ number_format($sumaPrecioGramoA, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #166534; font-size: 1.05rem;">
                                        S/ {{ number_format($sumaTotalA, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #1e40af;">
                                        {{ number_format($sumaPesoCA, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #1e40af;">
                                        {{ number_format($sumaPesoRA, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #666; font-size: 0.9rem;">
                                        <strong>TOTALES</strong>
                                    </td>
                                    <td colspan="5" style="text-align: right; padding-right: 10px;">

                                        <button type="button" id="btnCambiarEstadoA" class="btn btn-success"
                                            style="padding: 4px 10px;">
                                            Entregar
                                        </button>

                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endcan

                {{-- PAGINACIÓN --}}
                <div class="paginacion-personalizada">
                    {{-- Anterior --}}
                    @if ($comprasA->onFirstPage())
                        <span class="deshabilitado">« Anterior</span>
                    @else
                        <a href="{{ $comprasA->previousPageUrl() }}">« Anterior</a>
                    @endif

                    {{-- Números de página --}}
                    @for ($i = 1; $i <= $comprasA->lastPage(); $i++)
                        @if ($i == $comprasA->currentPage())
                            <span class="activo">{{ $i }}</span>
                        @else
                            <a href="{{ $comprasA->url($i) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Siguiente --}}
                    @if ($comprasA->hasMorePages())
                        <a href="{{ $comprasA->nextPageUrl() }}">Siguiente »</a>
                    @else
                        <span class="deshabilitado">Siguiente »</span>
                    @endif
                </div>
            @endif
        </div>

        {{-- ENTREGADOS --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0 10px 0;">
            <h2 style="color: #ffd700; font-size: 1.1rem; margin: 0;">
                🟠 ENTREGADOS ({{ $comprasE->total() }})
            </h2>

        </div>


        <div class="card">
            @if ($comprasE->isEmpty())
                <p style="padding: 40px; text-align:center; color:#666;">Aún no hay entregas registrados.</p>
            @else
                <!-- Contenedor con desplazamiento -->
                @can('ver compras')
                    <div style="overflow-x: auto; overflow-y: auto; max-width: 100%; max-height: 600px; margin: 0 auto;">
                        <table
                            style="width: 100%; min-width: 600px; border-collapse: collapse;  border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.1);">
                            <thead>
                                <tr>
                                    <th>Precio G.</th>
                                    <th>Total</th>
                                    <th>Peso C</th>
                                    <th>Peso R</th>
                                    <th>Nº Entrega</th>
                                    <th>Accion</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($comprasE as $e)
                                    <tr style="border-bottom: 1px solid #eee; transition: background 0.2s;">

                                        <td>
                                            {{ number_format($e->precio_gramo, 2, ',', '.') }}
                                        </td>
                                        <td>S/
                                            {{ number_format($e->total_compra, 2, ',', '.') }}
                                        </td>
                                        <td>
                                            {{ number_format($e->pesoC, 2, ',', '.') }}
                                        </td>
                                        <td>
                                            {{ $e->pesoR ? number_format($e->pesoR, 2, ',', '.') : '—' }}
                                        </td>
                                        <td>
                                            {{ $e->entrega_id ?? '-' }}
                                        </td>
                                        <td>
                                            <div style="text-align:right;">
                                                <a href="#"
                                                    onclick="editarCompra({{ $e->id }}, '{{ $e->pesoC }}', '{{ $e->pesoR }}')"
                                                    class="boton-ver">Editar</a>
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="padding: 40px; text-align: center; color: #888;">
                                            📋 No hay entregas registradas
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr style="background: #f3f4f6; font-weight: bold; border-top: 2px solid #ddd;">
                                    <td style="padding: 14px 12px; color: #b45309;">
                                        {{ number_format($sumaPrecioGramoE, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #166534; font-size: 1.05rem;">
                                        S/ {{ number_format($sumaTotalE, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #1e40af;">
                                        {{ number_format($sumaPesoCE, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #1e40af;">
                                        {{ number_format($sumaPesoRE, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #666; font-size: 0.9rem;">
                                        <strong>TOTALES</strong>
                                    </td>
                                    <td style="padding: 14px 12px; color: #666; font-size: 0.9rem;">
                                        <strong>Entregas</strong>
                                    </td>

                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endcan
                {{-- PAGINACIÓN --}}
                <div class="paginacion-personalizada">
                    {{-- Anterior --}}
                    @if ($comprasE->onFirstPage())
                        <span class="deshabilitado">« Anterior</span>
                    @else
                        <a href="{{ $comprasE->previousPageUrl() }}">« Anterior</a>
                    @endif

                    {{-- Números de página --}}
                    @for ($i = 1; $i <= $comprasE->lastPage(); $i++)
                        @if ($i == $comprasE->currentPage())
                            <span class="activo">{{ $i }}</span>
                        @else
                            <a href="{{ $comprasE->url($i) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Siguiente --}}
                    @if ($comprasE->hasMorePages())
                        <a href="{{ $comprasE->nextPageUrl() }}">Siguiente »</a>
                    @else
                        <span class="deshabilitado">Siguiente »</span>
                    @endif
                </div>



                {{-- ✅ Recorrer directamente las entregas únicas --}}

                <div style="display: grid; gap: 12px; margin: 15px 20PX;">
                    @forelse ($cantidadPorEntrega as $entregaId => $datos)
                        <div
                            style="
                            background: rgba(255,255,255,0.03);
                            border: 1px solid rgba(51,174,240,0.15);
                            border-radius: 10px;
                            padding: 14px 18px;
                            transition: all 0.2s ease;
                            ">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                                <div>
                                    <span style="color: #ffd700; font-weight: bold; font-size: 1rem;">Entrega
                                        #{{ $entregaId }}</span>
                                    <span style="color: #ccc; margin-left: 10px;">
                                        📦 {{ $datos->total_compras }} compra(s)
                                    </span>
                                </div>
                                <div style="text-align: right;">
                                    <div style="color: #90caf9; font-size: 0.9rem;">⚖️ {{ $datos->pesoReal }} g.</div>
                                    <div style="color: #81c784; font-weight: 600;">S/
                                        {{ number_format($datos->total_inversion, 2, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 30px; color: #666;">
                            📋 Sin entregas registradas
                        </div>
                    @endforelse
                </div>
            @endif
        </div>



        {{-- FINALIZADO --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0 10px 0;">
            <h2 style="color: #ffd700; font-size: 1.1rem; margin: 0;">
                🔵 FINALIZADOS ({{ $comprasC->total() }})
            </h2>
        </div>

        <div class="card">
            @if ($comprasC->isEmpty())
                <p style="padding: 40px; text-align:center; color:#666;">Aún no hay compras registrados.</p>
            @else
                <!-- Contenedor con desplazamiento -->
                @can('ver compras')
                    <div style="overflow-x: auto; overflow-y: auto; max-width: 100%; max-height: 600px; margin: 0 auto;">
                        <table
                            style="width: 100%; min-width: 600px; border-collapse: collapse;  border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.1);">
                            <thead>
                                <tr>
                                    <th>Precio G.</th>
                                    <th>Total</th>
                                    <th>Peso C</th>
                                    <th>Peso R</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($comprasC as $c)
                                    <tr style="border-bottom: 1px solid #eee; transition: background 0.2s;">

                                        <td>
                                            {{ number_format($c->precio_gramo, 2, ',', '.') }}</td>
                                        <td>S/
                                            {{ number_format($c->total_compra, 2, ',', '.') }}</td>
                                        <td>{{ number_format($c->pesoC, 2, ',', '.') }}</td>
                                        <td>
                                            {{ $c->pesoR ? number_format($c->pesoR, 2, ',', '.') : '—' }}
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="padding: 40px; text-align: center; color: #888;">
                                            📋 No hay compras registradas
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr style="background: #f3f4f6; font-weight: bold; border-top: 2px solid #ddd;">
                                    <td style="padding: 14px 12px; color: #b45309;">
                                        {{ number_format($sumaPrecioGramoC, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #166534; font-size: 1.05rem;">
                                        S/ {{ number_format($sumaTotalC, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #1e40af;">
                                        {{ number_format($sumaPesoCC, 2, ',', '.') }}
                                    </td>
                                    <td style="padding: 14px 12px; color: #1e40af;">
                                        {{ number_format($sumaPesoRC, 2, ',', '.') }}
                                    </td>

                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endcan
                {{-- PAGINACIÓN --}}
                <div class="paginacion-personalizada">
                    {{-- Anterior --}}
                    @if ($comprasC->onFirstPage())
                        <span class="deshabilitado">« Anterior</span>
                    @else
                        <a href="{{ $comprasC->previousPageUrl() }}">« Anterior</a>
                    @endif

                    {{-- Números de página --}}
                    @for ($i = 1; $i <= $comprasC->lastPage(); $i++)
                        @if ($i == $comprasC->currentPage())
                            <span class="activo">{{ $i }}</span>
                        @else
                            <a href="{{ $comprasC->url($i) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Siguiente --}}
                    @if ($comprasC->hasMorePages())
                        <a href="{{ $comprasC->nextPageUrl() }}">Siguiente »</a>
                    @else
                        <span class="deshabilitado">Siguiente »</span>
                    @endif
                </div>
            @endif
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

            <a href="{{ route('clientes.index') }}"
                class="nav-item {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <span class="nav-icon">👤</span> Clientes
            </a>
        </nav>

    </div>

    <!-- ========== MODAL ========== -->
    <div id="miModal" class="modal-fondo">
        <div class="modal-caja">
            <h3 id="tituloModal" style="color: #1E3A8A">Nuevo</h3>

            <form id="formCliente" method="POST" action="{{ route('compras.store') }}">
                @csrf
                <input type="hidden" name="_method" id="campoMetodo" value="POST">

                <div class="form-group">
                    <label style="color: #1E3A8A">Peso Compra</label>
                    <input type="text" name="pesoC" id="pesoC" class="form-input" required>
                </div>
                <div class="form-group">
                    <label style="color: #1E3A8A">Peso Real</label>
                    <input type="text" name="pesoR" id="pesoR" class="form-input" required maxlength="12">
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
        // ==============================================
        // 🚀VIGENTES - SELECCIÓN SIMPLE — GUARDA EN LOCALSTORAGE + SERVIDOR
        // ==============================================

        // Cargar al iniciar
        let seleccionados = [];
        let seleccionadosE = [];

        function cargarSeleccion() {
            // Primero intentar desde la sesión del servidor
            const desdeServidor = document.querySelector('meta[name="seleccionadosA"]')?.content;
            if (desdeServidor) {
                try {
                    seleccionados = JSON.parse(desdeServidor);
                } catch {
                    seleccionados = [];
                }
            }
            // Respaldo con localStorage
            if (!seleccionados.length) {
                const local = localStorage.getItem('compras_seleccionadasA');
                seleccionados = local ? JSON.parse(local) : [];
            }
            sincronizarVisual();
            actualizarBoton();
        }

        function guardarLocalmente() {
            localStorage.setItem('compras_seleccionadasA', JSON.stringify(seleccionados));
        }

        function sincronizarVisual() {
            document.querySelectorAll('.fila-checkboxA').forEach(cb => {
                cb.checked = seleccionados.includes(parseInt(cb.value));
            });
            actualizarCabecera();
        }

        function actualizarBoton() {
            const btn = document.getElementById('btnCambiarEstadoA');
            const contador = document.getElementById('contador-seleccionA');
            const total = seleccionados.length;

            if (btn) {
                btn.textContent = total > 0 ? `Entregar (${total})` : 'Entregar';
                btn.disabled = total === 0;
            }
            if (contador) {
                contador.textContent = total > 0 ? `${total} seleccionada(s)` : '';
            }
        }

        function actualizarCabecera() {
            const todos = document.querySelectorAll('.fila-checkboxA:not([disabled])');
            const cabecera = document.getElementById('seleccionarTodoA');
            if (!cabecera || todos.length === 0) return;

            const todosMarcados = Array.from(todos).every(cb =>
                seleccionados.includes(parseInt(cb.value))
            );
            cabecera.checked = todosMarcados;
        }

        // Marcar/desmarcar individual
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('fila-checkboxA')) {
                const id = parseInt(e.target.value);

                if (e.target.checked) {
                    if (!seleccionados.includes(id)) seleccionados.push(id);
                } else {
                    seleccionados = seleccionados.filter(i => i !== id);
                }

                guardarLocalmente();
                sincronizarVisual();
                actualizarBoton();

                // Sincronizar con servidor en segundo plano
                fetch(e.target.checked ?
                    '{{ route('compras.seleccionar') }}' :
                    '{{ route('compras.deseleccionar') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            id: id
                        })
                    });
            }

            // Seleccionar todo
            if (e.target && e.target.id === 'seleccionarTodoA') {
                const marcar = e.target.checked;
                document.querySelectorAll('.fila-checkboxA:not([disabled])').forEach(cb => {
                    const id = parseInt(cb.value);
                    cb.checked = marcar;

                    if (marcar && !seleccionados.includes(id)) {
                        seleccionados.push(id);
                        fetch('{{ route('compras.seleccionar') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id: id
                            })
                        });
                    } else if (!marcar) {
                        seleccionados = seleccionados.filter(i => i !== id);
                        fetch('{{ route('compras.deseleccionar') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id: id
                            })
                        });
                    }
                });
                guardarLocalmente();
                sincronizarVisual();
                actualizarBoton();
            }
        });

        // Entregar
        document.addEventListener('click', async function(e) {
            if (e.target && e.target.id === 'btnCambiarEstadoA') {
                e.preventDefault();

                if (seleccionados.length === 0) {
                    alert('⚠️ Selecciona al menos una compra');
                    return;
                }

                if (!confirm(`¿Crear UNA SOLA ENTREGA con ${seleccionados.length} compra(s)?`)) {
                    return;
                }

                const res = await fetch('{{ route('compras.entregar-masivo') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        ids: seleccionados
                    })
                });

                const data = await res.json();
                if (data.success) {
                    alert(`✅ ${data.mensaje}`);
                    localStorage.removeItem('compras_seleccionadasA');
                    window.location.reload();
                } else {
                    alert('❌ ' + data.mensaje);
                }
            }
        });

        // Limpiar selección
        document.getElementById('btnLimpiarA')?.addEventListener('click', function() {
            if (confirm('¿Limpiar toda la selección?')) {
                seleccionados = [];
                localStorage.removeItem('compras_seleccionadasA');
                sincronizarVisual();
                actualizarBoton();
                // Limpiar también en servidor
                fetch('{{ route('compras.limpiar-seleccion') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
            }
        });


        // ==============================================
        // ENTTEGADOS - SELECCIÓN SIMPLE — GUARDA EN LOCALSTORAGE + SERVIDOR
        // ==============================================

        function cargarSeleccionE() {
            // Primero intentar desde la sesión del servidor
            const desdeServidor = document.querySelector('meta[name="seleccionadosE"]')?.content;
            if (desdeServidor) {
                try {
                    seleccionadosE = JSON.parse(desdeServidor);
                } catch {
                    seleccionadosE = [];
                }
            }
            // Respaldo con localStorage
            if (!seleccionadosE.length) {
                const local = localStorage.getItem('compras_seleccionadasE');
                seleccionadosE = local ? JSON.parse(local) : [];
            }
            sincronizarVisualE();
            actualizarBotonE();
        }

        function guardarLocalmenteE() {
            localStorage.setItem('compras_seleccionadasE', JSON.stringify(seleccionadosE));
        }

        function sincronizarVisualE() {
            document.querySelectorAll('.fila-checkboxE').forEach(cb => {
                cb.checked = seleccionadosE.includes(parseInt(cb.value));
            });
            actualizarCabeceraE();
        }

        function actualizarBotonE() {
            const btn = document.getElementById('btnCambiarEstadoE');
            const contador = document.getElementById('contador-seleccionE');
            const total = seleccionadosE.length;

            if (btn) {
                btn.textContent = total > 0 ? `Entregar (${total})` : 'Entregar';
                btn.disabled = total === 0;
            }
            if (contador) {
                contador.textContent = total > 0 ? `${total} seleccionada(s)` : '';
            }
        }

        function actualizarCabeceraE() {
            const todos = document.querySelectorAll('.fila-checkboxE:not([disabled])');
            const cabecera = document.getElementById('seleccionarTodoE');
            if (!cabecera || todos.length === 0) return;

            const todosMarcados = Array.from(todos).every(cb =>
                seleccionadosE.includes(parseInt(cb.value))
            );
            cabecera.checked = todosMarcados;
        }

        // Marcar/desmarcar individual
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('fila-checkboxE')) {
                const id = parseInt(e.target.value);

                if (e.target.checked) {
                    if (!seleccionadosE.includes(id)) seleccionadosE.push(id);
                } else {
                    seleccionadosE = seleccionadosE.filter(i => i !== id);
                }

                guardarLocalmenteE();
                sincronizarVisualE();
                actualizarBotonE();

                // Sincronizar con servidor en segundo plano
                fetch(e.target.checked ?
                    '{{ route('compras.seleccionarE') }}' :
                    '{{ route('compras.deseleccionarE') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            id: id
                        })
                    });
            }

            // Seleccionar todo
            if (e.target && e.target.id === 'seleccionarTodoE') {
                const marcar = e.target.checked;
                document.querySelectorAll('.fila-checkboxE:not([disabled])').forEach(cb => {
                    const id = parseInt(cb.value);
                    cb.checked = marcar;

                    if (marcar && !seleccionadosE.includes(id)) {
                        seleccionadosE.push(id);
                        fetch('{{ route('compras.seleccionarE') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id: id
                            })
                        });
                    } else if (!marcar) {
                        seleccionadosE = seleccionadosE.filter(i => i !== id);
                        fetch('{{ route('compras.deseleccionarE') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                id: id
                            })
                        });
                    }
                });
                guardarLocalmenteE();
                sincronizarVisualE();
                actualizarBotonE();
            }
        });

        // Entregar
        document.addEventListener('click', async function(e) {
            if (e.target && e.target.id === 'btnCambiarEstadoE') {
                e.preventDefault();

                if (seleccionadosE.length === 0) {
                    alert('⚠️ Selecciona al menos una compra');
                    return;
                }

                if (!confirm(`¿Crear UNA SOLA ENTREGA con ${seleccionadosE.length} compra(s)?`)) {
                    return;
                }

                const res = await fetch('{{ route('compras.entregar-masivo') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        ids: seleccionadosE
                    })
                });

                const data = await res.json();
                if (data.success) {
                    alert(`✅ ${data.mensaje}`);
                    localStorage.removeItem('compras_seleccionadasE');
                    window.location.reload();
                } else {
                    alert('❌ ' + data.mensaje);
                }
            }
        });

        // Limpiar selección
        document.getElementById('btnLimpiarE')?.addEventListener('click', function() {
            if (confirm('¿Limpiar toda la selección?')) {
                seleccionadosE = [];
                localStorage.removeItem('compras_seleccionadasE');
                sincronizarVisualE();
                actualizarBotonE();
                // Limpiar también en servidor
                fetch('{{ route('compras.limpiar-seleccionE') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
            }
        });


        //------------------------------------------------------------
        // MODAL Y SUBMENUS 
        //------------------------------------------------------------
        const modal = document.getElementById('miModal');
        const form = document.getElementById('formCliente');
        const titulo = document.getElementById('tituloModal');
        const metodo = document.getElementById('campoMetodo');
        const urlBase = '{{ route('compras.store') }}';
        const enlaceAnalisis = document.getElementById('menuAnalisis');
        const submenuAnalisis = document.getElementById('submenuAnalisis');
        const enlaceCompras = document.getElementById('menuCompras');
        const submenuCompras = document.getElementById('submenuCompras');

        document.getElementById('btnNuevo')?.addEventListener('click', () => {
            form.reset();
            form.action = urlBase;
            metodo.value = 'POST';
            titulo.textContent = 'Nuevo';
            modal.classList.add('activo');
        });

        window.editarCompra = function(id, pesoC, pesoR) {
            form.reset();
            form.action = urlBase.replace('/compras', '/compras/' + id);
            metodo.value = 'PUT';
            titulo.textContent = 'Editar Compra';
            document.getElementById('pesoC').value = pesoC;
            document.getElementById('pesoR').value = pesoR;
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

        // Iniciar
        //document.addEventListener('DOMContentLoaded', cargarSeleccion);

        // Iniciar
        document.addEventListener('DOMContentLoaded', function() {
            cargarSeleccion(); // ✅ Primera tabla — funcionando bien
            cargarSeleccionE(); // ✅ Segunda tabla — ¡ESTA FALTABA!
        });
    </script>



@endsection

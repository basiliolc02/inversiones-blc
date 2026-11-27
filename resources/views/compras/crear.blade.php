<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COMPRA MAYOR - BUY BLC</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            padding: 100px 0 100px;
            color: #fff;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            transition: background-color 0s 600000s, color 0s 600000s !important;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
            padding: 0 10px;
        }

        .cabecera {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: #1e1e2f;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .cabecera .user-info {
            display: flex;
            flex-direction: column;
        }

        .cabecera .user-name {
            color: #ffd700;
            font-weight: bold;
            font-size: 0.95rem;
        }

        .cabecera .user-email {
            color: #888;
            font-size: 0.75rem;
            margin-top: 2px;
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

        .header_container {
            text-align: center;
            margin-bottom: 16px;
        }

        .header_container h1 {
            font-size: 1.6rem;
            font-weight: 900;
            color: #ffd700;
            text-shadow: 0 2px 10px rgba(255, 215, 0, 0.3);
            text-transform: uppercase;
        }

        .fecha-hora {
            color: #ccc;
            font-size: 0.75rem;
            margin-top: 8px;
        }

        .card {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 5px;
            /* 15 */
            margin-bottom: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 215, 0, 0.1);
        }

        .card-title {
            font-size: 1.1rem;
            color: #ffd700;
            margin: 10px 0 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            margin-bottom: 6px;
            color: #ccc;
            font-size: 0.9rem;
        }




        /* Para pantallas pequeñas: poner en columna */
        @media (max-width: 480px) {
            .row-two {
                grid-template-columns: 1fr;
                /* Uno debajo del otro */
                gap: 10px;
            }

            .row-three {
                grid-template-columns: 1fr;
            }

            /* Ajustar formato de fecha para móvil */
            input[type="date"] {
                font-size: 0.85rem;
            }
        }

        .input-group input,
        .input-group select,
        .input-group textarea {
            width: 100%;
            padding: 10px 8px;
            background: #2a2a3c;
            border: 2px solid #ffd700;
            border-radius: 12px;
            color: #fff;
            font-size: 0.9rem;
            outline: none;
            transition: all 0.3s;
            max-width: 100%;
            /* ✅ No exceder el contenedor */
            box-sizing: border-box;
            /* ✅ Incluir borde en el ancho */
        }

        /* Asegurar que los inputs NO se desborden */

        .input-group input:focus,
        .input-group select:focus {
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2);
        }

        .row-two {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            width: 100%;
        }


        .toggle-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
        }

        .toggle {
            width: 45px;
            height: 24px;
            background: #444;
            border-radius: 15px;
            position: relative;
            cursor: pointer;
            transition: background 0.3s;
        }

        .toggle.active {
            background: #00c853;
        }

        .toggle::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            top: 2px;
            left: 2px;
            transition: transform 0.3s;
        }

        .toggle.active::after {
            transform: translateX(21px);
        }

        /* En móvil: cada campo en su propia fila */
        @media (max-width: 480px) {
            .row-two {
                grid-template-columns: 1fr;
                /* Uno debajo del otro */
                gap: 12px;
            }

            .row-three {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            input[type="date"] {
                width: 100%;
                display: block;
            }
        }

        .row-three {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
        }

        /* ========== TABLA DINÁMICA ========== */
        .tabla-detalle {
            width: 100%;
            border-collapse: separate;
            border-spacing: 4px;
            margin-top: 10px;
        }

        .tabla-detalle th {
            background: #2a2a3c;
            color: #ffd700;
            padding: 10px 6px;
            font-size: 0.8rem;
            text-align: center;
            border-radius: 8px;
        }

        .tabla-detalle td {
            padding: 2px;
            /* blc 4 */
        }

        .tabla-detalle input {
            width: 100%;
            padding: 6px 2px;
            /* 8 y 6 */
            background: #2a2a3c;
            border: 1px solid #444;
            border-radius: 8px;
            color: #fff;
            font-size: 0.8rem;
            /* 0.9*/
            /*text-align: right; */
            outline: none;
        }

        .tabla-detalle input:focus {
            border-color: #ffd700;
        }

        .tabla-detalle .btn-eliminar-fila {
            background: #ff6b6b33;
            border: none;
            color: #ff6b6b;
            width: 25px;
            /* 35 */
            height: 25px;
            /* 35 */
            border-radius: 50%;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s;
        }

        .tabla-detalle .btn-eliminar-fila:hover {
            background: #ff6b6b;
            color: #fff;
        }

        .btn-agregar-fila {
            width: 100%;
            padding: 10px;
            background: transparent;
            border: 2px dashed #ffd700;
            color: #ffd700;
            border-radius: 12px;
            cursor: pointer;
            font-size: 0.9rem;
            margin: 10px 0;
            transition: all 0.2s;
        }

        .btn-agregar-fila:hover {
            background: #ffd70022;
        }

        /* ========== TOTALES ========== */
        .fila-total {
            display: flex;
            justify-content: space-between;
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .fila-total:last-child {
            border-bottom: none;
        }

        .fila-total.etiqueta {
            color: #ccc;
        }

        .fila-total.valor {
            font-weight: 700;
        }

        .fila-total.destacado {
            font-size: 1.2rem;
            color: #ffd700;
        }

        .fila-total.verde {
            color: #00ff88;
        }

        .btn-guardar {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #ffd700, #ffed4a);
            color: #000;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 15px;
            transition: transform 0.2s;
        }

        .btn-guardar:active {
            transform: scale(0.98);
        }

        .mensaje {
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
            text-align: center;
        }

        .mensaje.exito {
            background: #00ff8822;
            color: #00ff88;
        }

        .mensaje.error {
            background: #ff6b6b22;
            color: #ff6b6b;
        }

        /* ========== MENÚ INFERIOR ========== */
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

        .copy-right {
            color: #ccc;
            font-size: 0.7rem;
            margin-top: 15px;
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
</head>

<body>

    {{-- CABECERA FIJA --}}
    <div class="cabecera">
        <div class="user-info">
            <span class="user-name">👤 {{ Auth::user()->name }}</span>
            <span class="user-email">{{ Auth::user()->email }}</span>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Salir</button>
        </form>
    </div>

    <div class="container">
        <div class="header_container">
            <h1 class="titulo-principal">ANALISIS</h1>
            <div class="fecha-hora" id="fechaHora"></div>
        </div>

        {{-- MENSAJE DE ESTADO --}}
        <div id="mensaje" class="mensaje" style="display: none;"></div>

        {{-- FORMULARIO PRINCIPAL --}}
        @can('crear compras')
            <form id="formCompra" action="{{ route('compra_mayors.guardar') }}" method="POST">
                @csrf
                {{-- ✅ Campos ocultos para asegurar que se envíen al guardar la compra blc --}}
                <input type="hidden" name="onza" id="onza_oculto">
                <input type="hidden" name="dolar" id="dolar_oculto">
                <input type="hidden" name="descuento" id="descuento_oculto">
                <input type="hidden" name="proconzaC" id="proconzaC_oculto">

                {{-- DATOS GENERALES --}}
                <div class="card">
                    <h2 class="card-title">📋 Datos de la Compra</h2>

                    <div class="row-two">

                        <div class="input-group">
                            <label>Cliente *</label>

                            <!-- Contenedor del buscador + lista -->
                            <div style="position: relative;">
                                <!-- Campo de búsqueda -->
                                <input type="text" id="buscar_cliente" placeholder="🔍 Escribe para buscar cliente..."
                                    oninput="filtrarClientes(this.value)" autocomplete="off"
                                    style="width: 100%; padding: 10px 12px; background: #2a2a3c; border: 2px solid #ffd700; border-radius: 12px; color: #fff; font-size: 0.9rem; outline: none;">

                                <!-- Lista desplegable de clientes -->
                                <ul id="lista_clientes"
                                    style="position: absolute; top: 100%; left: 0; right: 0; max-height: 250px; overflow-y: auto; margin: 4px 0 0 0; padding: 0; list-style: none; background: #2a2a3c; border: 2px solid #ffd700; border-radius: 12px; z-index: 9999; display: none;">

                                    @foreach ($clientes as $c)
                                        <li class="item-cliente" data-id="{{ $c->id }}"
                                            data-nombre="{{ $c->nombres }}" onclick="seleccionarCliente(this)">
                                            {{ $c->nombres }}
                                        </li>
                                    @endforeach
                                </ul>

                                <!-- Campo oculto que envía el ID (igual que antes) -->
                                <input type="hidden" name="cliente_id" id="cliente_select" required>
                            </div>

                        </div>


                        <div class="input-group">
                            <label>Estado</label>
                            <select name="estado">
                                <option value="aperturado" selected>Aperturado</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="cerrado">Cerrado</option>
                            </select>
                        </div>
                    </div>

                    {{-- <div class="row-three"> --}}
                    <div class="row-two">
                        <div class="input-group">
                            <label>Onza</label>
                            <input type="number" name="onza" id="onza" value="{{ $ultimo->onza ?? '' }}"
                                step="0.01" required>
                        </div>

                        <div class="input-group">
                            <label>Proc. Onza</label>
                            <input type="number" name="proconzaC" id="proconzaC" step="0.01"
                                value="{{ $proconza ?? ($ultimo->proconza ?? 31.1) }}" readonly> {{-- value="{{ $proconza ?? '' }}"  --}}
                        </div>
                    </div>

                    <div class="row-two">
                        <div class="input-group">
                            <label>Dolar</label>
                            <input type="number" name="dolar" id="dolar" value="{{ $ultimo->dolar ?? '' }}"
                                step="0.01" required>
                        </div>
                        <div class="input-group">
                            <label>Desc.</label>
                            <input type="number" name="descuento" id="descuento" value="{{ $ultimo->descuento ?? '' }}"
                                step="0.0001" value="0">
                        </div>

                        <div id="estado_guardado" style="color: #facc15; margin-top: 10px; display: none;">
                            ✅ Autoguardado
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Observaciones</label>
                        <textarea name="obs" rows="2" placeholder="Notas opcionales..."></textarea>
                    </div>
                    <div class="toggle-group">
                        <label>Truncar decimales</label>
                        {{-- <div class="toggle active" id="truncado"
                        onclick="this.classList.toggle('active'); calcularTotales();">
                    </div> --}}
                        <div class="toggle active" id="truncado"
                            onclick="this.classList.toggle('active'); calcularTodoFilas()">
                        </div>
                    </div>
                </div>

                {{-- TABLA DE DETALLES --}}
                <div class="card">
                    <h2 class="card-title">📝 Detalle de Compra</h2>

                    <table class="tabla-detalle" id="tablaDetalles">
                        <thead>
                            <tr>
                                <th style="width:18%">Peso</th>
                                <th style="width:18%">Ley</th>
                                <th style="width:18%">Fino</th>
                                {{-- <th style="width:18%">ProconzaC</th> --}}
                                <th style="width:18%">Sub Total</th>
                                <th style="width:10%"></th>
                            </tr>
                        </thead>
                        <tbody id="cuerpoTabla">
                            {{-- FILAS SE AGREGAN AQUÍ DINÁMICAMENTE --}}
                        </tbody>
                    </table>

                    <button type="button" class="btn-agregar-fila" onclick="agregarFila()">
                        ➕ Agregar fila
                    </button>

                    {{-- TOTALES --}}
                    <div class="fila-total">
                        <span class="etiqueta">Peso Total:</span>
                        <span class="valor" id="peso_total">0.00 g</span>
                    </div>
                    <div class="fila-total">
                        <span class="etiqueta">Fino Total:</span>
                        <span class="valor" id="fino_total">0.00 g</span>
                    </div>
                    <div class="fila-total destacado">
                        <span class="etiqueta">MONTO TOTAL:</span>
                        <span class="valor verde" id="monto_total">S/. 0.00</span>
                    </div>
                </div>
                @can('crear compras')
                    <button type="submit" class="btn-guardar">💾 GUARDAR COMPRA</button>
                @endcan
                {{-- ✅ ID de compra para registrar adelantos --}}
                <input type="hidden" id="compra_actual_id" value="{{ session('compra_actual_id') }}">

                {{-- 💰 SECCIÓN DE ADELANTO Y CIERRE --}}
                <div class="card" id="seccionCierre"
                    style="border-color: #00ff88; margin-top:20px; display: {{ session('compra_actual_id') ? 'block' : 'none' }};">
                    <h2 class="card-title">💰 Adelanto y Cierre</h2>

                    <div class="row-two">
                        <div class="input-group">
                            <label>Monto Adelanto (S/.)</label>
                            <input type="number" id="nuevo_adelanto" step="0.01" placeholder="0.00">
                            <button type="button" class="btn-guardar"
                                style="background:linear-gradient(90deg, #22c55e, #16a34a); margin-top:8px; padding:10px;"
                                onclick="registrarAdelanto()">
                                ➕ Registrar Adelanto
                            </button>
                        </div>
                        <div class="input-group">
                            <label>Adelanto Acumulado</label>
                            <input type="text" id="adelanto_total" value="S/. 0.00" readonly
                                style="background:#1a1a2e; color:#ffd700; font-weight:bold;">
                        </div>
                    </div>

                    <div style="border-top: 1px dashed #ffd700; margin: 20px 0; padding-top:20px;">
                        <p style="color:#888; font-size:0.85rem; margin-bottom:15px;">
                            ⚠️ Al cerrar se recalcula todo con el valor de ONZA y DÓLAR actual
                        </p>
                        <div class="row-two">
                            <div class="input-group">
                                <label>Onza al Cierre</label>
                                <input type="number" id="onza_cierre" step="0.01"
                                    value="{{ $ultimo->onza ?? '' }}">
                            </div>
                            <div class="input-group">
                                <label>Dólar al Cierre</label>
                                <input type="number" id="dolar_cierre" step="0.01"
                                    value="{{ $ultimo->dolar ?? '' }}">
                            </div>
                        </div>
                        <div class="fila-total destacado" style="margin-top:15px;">
                            <span class="etiqueta">Monto Recalculado:</span>
                            <span class="valor" id="monto_recalculado">S/. 0.00</span>
                        </div>
                        <div class="fila-total destacado verde">
                            <span class="etiqueta">SALDO A PAGAR:</span>
                            <span class="valor" id="saldo_mostrar">S/. 0.00</span>
                        </div>
                        <button type="button" class="btn-guardar"
                            style="background:linear-gradient(90deg, #00ff88, #00cc6a); margin-top:20px;"
                            onclick="confirmarCierre()">
                            ✅ CERRAR COMPRA 🧾 IMPRIMIR
                        </button>
                    </div>
                </div>
            </form>
        @endcan
        <div class="copy-right">
            <span>© Bashio Luke | Gracias por su preferencia</span>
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

        <a href="{{ route('clientes.index') }}"
            class="nav-item {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> Clientes
        </a>
    </nav>

    <script>
        // ==============================================
        // 🔢 FECHA Y HORA
        // ==============================================
        function mostrarFechaHora() {
            const ahora = new Date();
            const dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
            const meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
            const fechaFormateada =
                `${dias[ahora.getDay()]} ${ahora.getDate()} ${meses[ahora.getMonth()]} ${ahora.getFullYear()}`;
            document.getElementById('fechaHora').textContent = fechaFormateada;
        }

        // ==============================================
        // 📋 TABLA DINÁMICA
        // ==============================================
        let contadorFilas = 0;

        function agregarFila() {
            const tbody = document.getElementById('cuerpoTabla');
            const fila = document.createElement('tr');
            fila.setAttribute('data-fila', ++contadorFilas);
            fila.innerHTML = `
        <td>
            <input type="number" name="detalles[${contadorFilas}][peso]" 
                   class="input-peso" step="0.01" value="0.0" required oninput="calcularFila(this)">
        </td>
        <td>
            <input type="number" name="detalles[${contadorFilas}][ley]" 
                   class="input-ley" step="0.0001" value="0.0" required oninput="calcularFila(this)">
        </td>
        <td>
            <input type="number" name="detalles[${contadorFilas}][fino]" 
                   class="input-fino" step="0.01" readonly style="background:#1a1a2e; color:#ffd700; font-weight:bold;">
        </td>
        <td>
            <input type="number" name="detalles[${contadorFilas}][sub_total]" 
                   class="input-subtotal" step="0.01" readonly style="background:#1a1a2e; color:#00ff88; font-weight:bold;">
        </td>
        <td style="text-align:center;">
            <button type="button" class="btn-eliminar-fila" onclick="eliminarFila(this)">×</button>
        </td>
    `;
            tbody.appendChild(fila);
            calcularTotales();
        }

        function eliminarFila(boton) {
            boton.closest('tr').remove();
            calcularTotales();
        }

        /*
        <td>
            <input type="number" name="detalles[${contadorFilas}][proconzaC]" 
                   class="input-proconza" step="0.01" value="31.1035" required oninput="calcularFila(this)">
        </td>
        */

        /*------------------------------------------------------------------*/
        // Constante para truncar decimales
        /*------------------------------------------------------------------*/

        const truncar = (num, decimales = 0) => {
            const f = 10 ** decimales;
            return Math.trunc(num * f) / f;
        }

        /*------------------------------------------------------------------*/
        // Calcular la fila insertada y  truncar decimales de fino subtotales
        /*------------------------------------------------------------------*/

        function calcularFila(input) {
            // ✅ Verificar que el input exista
            if (!input) {
                console.log('⚠️ input no definido');
                return;
            }

            const truncado = document.getElementById('truncado').classList.contains('active'); /*blc*/

            // ✅ Buscar la fila con respaldo seguro
            const fila = input.closest ? input.closest('tr') : null;
            if (!fila) {
                console.log('⚠️ No se encontró la fila del input');
                return;
            }

            // ✅ Leer valores con protección
            const pesoEl = fila.querySelector('.input-peso');
            const leyEl = fila.querySelector('.input-ley');

            const peso = pesoEl ? (parseFloat(pesoEl.value) || 0) : 0;
            let ley = leyEl ? (parseFloat(leyEl.value) || 0) : 0;

            if (ley >= 1) {
                ley = ley / 100;
            }

            const onzaEl = document.getElementById('onza');
            const dolarEl = document.getElementById('dolar');
            const descEl = document.getElementById('descuento');

            const onza = onzaEl ? (parseFloat(onzaEl.value) || 0) : 0;
            const dolar = dolarEl ? (parseFloat(dolarEl.value) || 0) : 0;
            const descuento = descEl ? (parseFloat(descEl.value) || 0) : 0;

            let fino = peso * ley;
            const precioGramo = (onza / 31.1035) * dolar * (1 - descuento / 100);
            let subtotal = fino * precioGramo;

            // Truncar fino si está activado
            if (truncado) {
                //precioFinalGramo = Math.floor(precioFinalGramo * 100) / 100;
                fino = truncar(fino);
                subtotal = truncar(subtotal);
            }
            // ✅ Escribir resultados solo si los campos existen
            const finoEl = fila.querySelector('.input-fino');
            const subEl = fila.querySelector('.input-subtotal');

            if (finoEl) finoEl.value = fino.toFixed(4);
            if (subEl) subEl.value = subtotal.toFixed(2);

            calcularTotales();
        }

        function calcularTodoFilas() {
            // Recorre TODAS las filas y recalcula cada una
            document.querySelectorAll('#cuerpoTabla tr').forEach(fila => {
                const pesoInput = fila.querySelector('.input-peso');
                if (pesoInput) {
                    // Llamamos tu función existente con el input real de la fila
                    calcularFila(pesoInput);
                }
            });
        }

        function calcularFila2(input) {
            const fila = input.closest('tr');
            const peso = parseFloat(fila.querySelector('.input-peso').value) || 0;
            let ley = parseFloat(fila.querySelector('.input-ley').value) || 0;
            //const proconza = parseFloat(fila.querySelector('.input-proconza').value) || 0;
            const truncado = document.getElementById('truncado').classList.contains('active'); /*blc*/


            // Normalizar ley: si es mayor a 1, dividir entre 100
            if (ley >= 1) ley /= 100;

            // Cálculos por fila
            let fino = peso * ley;
            const onza = parseFloat(document.getElementById('onza').value) || 0;
            const dolar = parseFloat(document.getElementById('dolar').value) || 0;
            const descuento = parseFloat(document.getElementById('descuento').value) || 0;


            // Truncar fino si está activado
            if (truncado) {
                //precioFinalGramo = Math.floor(precioFinalGramo * 100) / 100;
                fino = truncar(fino);
            }

            let precioGramo = (onza / 31.1035) * dolar; // let precioGramo = (onza / proconza) * dolar;
            precioGramo = precioGramo * (1 - descuento / 100);
            let subtotal = fino * precioGramo;

            // Truncar subtotal si está activado
            if (truncado) {
                //precioFinalGramo = Math.floor(precioFinalGramo * 100) / 100;
                subtotal = truncar(subtotal);
            }

            // Mostrar
            fila.querySelector('.input-fino').value = fino.toFixed(2); // blc 4
            fila.querySelector('.input-subtotal').value = subtotal.toFixed(2);

            calcularTotales();
        }

        function calcularTotales() {
            const filas = document.querySelectorAll('#cuerpoTabla tr');

            let pesoTotal = 0,
                finoTotal = 0,
                montoTotal = 0;

            filas.forEach(fila => {
                pesoTotal += parseFloat(fila.querySelector('.input-peso').value) || 0;
                finoTotal += parseFloat(fila.querySelector('.input-fino').value) || 0;
                montoTotal += parseFloat(fila.querySelector('.input-subtotal').value) || 0;
            });

            document.getElementById('peso_total').textContent = pesoTotal.toFixed(2) + ' g';
            document.getElementById('fino_total').textContent = finoTotal.toFixed(2) + ' g'; /* blc */
            document.getElementById('monto_total').textContent = 'S/. ' + montoTotal.toFixed(2);
        }

        // Recalcular todo cuando cambien valores de cabecera
        ['onza', 'dolar', 'descuento'].forEach(id => {
            document.getElementById(id).addEventListener('input', () => {
                document.querySelectorAll('#cuerpoTabla tr').forEach(fila => {
                    calcularFila(fila.querySelector('.input-peso'));
                });
            });
        });

        /*------------------------------------------------------------------*/
        // ⏱️ Espera a que el usuario deje de escribir antes de guardar blc
        /*------------------------------------------------------------------*/

        let temporizador;

        function guardarCambiosOnza() {
            const onza = document.getElementById('onza').value;
            const dolar = document.getElementById('dolar').value;
            const descuento = document.getElementById('descuento').value;

            // Solo guardar si hay valores
            if (!onza || !dolar || !descuento) return;

            // Mostrar indicador
            const estado = document.getElementById('estado_guardado');
            estado.style.display = 'block';

            // Enviar a Laravel
            fetch('{{ route('guardar.valores') }}', { // ✅ Ruta correcta
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        onza: document.getElementById('onza').value,
                        dolar: document.getElementById('dolar').value,
                        descuento: document.getElementById('descuento').value
                    })
                })
                .then(res => res.json())
                .then(datos => {
                    const estado = document.getElementById('estado_guardado');
                    estado.style.display = 'block';
                    estado.textContent = '✅ Autoguardado';
                    estado.style.color = '#facc15';
                    setTimeout(() => estado.style.display = 'none', 1500);
                })
                .catch(err => {
                    console.error('Error:', err);
                    const estado = document.getElementById('estado_guardado');
                    estado.textContent = '⚠️ Error al guardar';
                    estado.style.color = '#ef4444';
                    estado.style.display = 'block';
                });
        }

        // 🎯 Detectar cambios en CUALQUIER campo
        ['onza', 'dolar', 'descuento'].forEach(id => {
            document.getElementById(id).addEventListener('input', () => {
                // Cancelar espera anterior si sigue escribiendo
                clearTimeout(temporizador);
                // Esperar 600ms después de que deje de escribir
                temporizador = setTimeout(guardarCambiosOnza, 600);
            });
        });


        // ==============================================
        // 🔄 SINCRONIZAR VALORES A CAMPOS OCULTOS
        // ==============================================
        function sincronizarValores() {
            document.getElementById('onza_oculto').value = document.getElementById('onza').value;
            document.getElementById('dolar_oculto').value = document.getElementById('dolar').value;
            document.getElementById('descuento_oculto').value = document.getElementById('descuento').value;
            document.getElementById('proconzaC_oculto').value = document.getElementById('proconzaC').value;
        }

        ['onza', 'dolar', 'descuento', 'proconzaC'].forEach(id => {
            document.getElementById(id).addEventListener('input', () => {
                sincronizarValores(); // ✅ Agrega esto
                calcularTotales();
                document.querySelectorAll('#cuerpoTabla tr').forEach(fila => {
                    calcularFila(fila.querySelector('.input-peso'));
                });
            });
        });

        document.getElementById('formCompra').addEventListener('submit', function(e) {
            e.preventDefault(); // ✅ Prevenir primero

            // Validar cliente seleccionado
            const clienteId = document.getElementById('cliente_select').value;
            if (!clienteId) {
                alert('⚠️ Por favor selecciona un cliente');
                return;
            }

            // Validar que haya al menos una fila
            const filas = document.querySelectorAll('#cuerpoTabla tr');
            if (filas.length === 0) {
                alert('⚠️ Agrega al menos un detalle de compra');
                return;
            }

            // Sincronizar antes de enviar
            sincronizarValores();

            // Feedback visual
            const mensaje = document.getElementById('mensaje');
            mensaje.style.display = 'block';
            mensaje.className = 'mensaje exito';
            mensaje.textContent = '⏳ Guardando compra...';

            // Bloquear botón
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Guardando...';

            // ✅ Enviar formulario
            this.submit();
        });

        // ==============================================
        // 🔄 ACTUALIZAR PROCONZA automáticamente
        // ==============================================
        function actualizarProconza() {
            const onza = parseFloat(document.getElementById('onza').value) || 0;
            const descuento = parseFloat(document.getElementById('descuento').value) || 0;

            // Fórmula: proconza = (onza / 31.1035) * (1 - descuento/100)
            let proconza = (onza / 31.1035) * (1 - (descuento / 100));

            // ✅ TRUNCAR a 2 decimales SIN redondear
            proconza = Math.floor(proconza * 100) / 100;

            // Actualizar el campo visible
            document.getElementById('proconzaC').value = proconza;

            // También actualizar el campo oculto si lo usas
            const oculto = document.getElementById('proconzaC_oculto');
            if (oculto) oculto.value = proconza;
        }

        // 🎯 Ejecutar cuando cambie Onza o Descuento
        ['onza', 'descuento'].forEach(id => {
            const campo = document.getElementById(id);
            if (campo) {
                campo.addEventListener('input', actualizarProconza);
            }
        });


        // ==============================================
        // 🚀 INICIALIZAR
        // ==============================================
        document.addEventListener('DOMContentLoaded', () => {
            mostrarFechaHora();
            agregarFila(); // Agregar primera fila automáticamente
            sincronizarValores(); // ✅ Valores iniciales blc
            // ✅ Forzar cálculo después de agregar fila
            // setTimeout(() => calcularTotales(), 50);
            // ✅ Esperar un instante y recalcular
            setTimeout(() => {
                calcularTotales();
                // Forzar cálculo en la fila recién creada
                const primeraFila = document.querySelector('#cuerpoTabla tr');
                if (primeraFila) {
                    calcularFila(primeraFila.querySelector('.input-peso'));
                }
            }, 50);
            actualizarProconza();
        });

        // Envío del formulario con feedback
        document.getElementById('formCompra').addEventListener('submit', function(e) {
            const mensaje = document.getElementById('mensaje');
            mensaje.style.display = 'block';
            mensaje.className = 'mensaje exito';
            mensaje.textContent = '⏳ Guardando...';

            // ✅ Prevenir doble envío
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Guardando...';
        });

        // ==============================================
        // 🚀 BUSCAR CLIENTE
        // ==============================================

        // Mostrar lista al hacer clic en el buscador
        document.getElementById('buscar_cliente').addEventListener('focus', function() {
            document.getElementById('lista_clientes').style.display = 'block';
        });

        // Filtrar clientes según lo que se escribe
        function filtrarClientes(texto) {
            const lista = document.getElementById('lista_clientes');
            const items = lista.querySelectorAll('.item-cliente');
            let hayCoincidencias = false;

            texto = texto.toLowerCase().trim();

            items.forEach(item => {
                const nombre = item.dataset.nombre.toLowerCase();
                if (nombre.includes(texto) || texto === '') {
                    item.style.display = 'block';
                    hayCoincidencias = true;
                } else {
                    item.style.display = 'none';
                }
            });

            lista.style.display = 'block';

            if (!hayCoincidencias && texto !== '') {
                lista.innerHTML =
                    '<li style="padding: 10px; color: #888; text-align: center;">No se encontraron clientes</li>';
            }
            // Restaurar lista si se borra todo
            if (texto === '') {
                restaurarLista();
            }
        }

        function restaurarLista() {
            // Se recarga la lista completa desde los datos originales
            const lista = document.getElementById('lista_clientes');
            const clientes = @json($clientes);
            lista.innerHTML = '';
            clientes.forEach(c => {
                const li = document.createElement('li');
                li.className = 'item-cliente';
                li.dataset.id = c.id;
                li.dataset.nombre = c.nombres;
                li.onclick = function() {
                    seleccionarCliente(this);
                };
                li.textContent = c.nombres;
                li.style.padding = '10px 12px';
                li.style.cursor = 'pointer';
                li.style.borderBottom = '1px solid #444';
                li.onmouseover = function() {
                    this.style.background = '#3a3a5c';
                };
                li.onmouseout = function() {
                    this.style.background = 'transparent';
                };
                lista.appendChild(li);
            });
        }

        // Seleccionar cliente al hacer clic
        function seleccionarCliente(elemento) {
            const id = elemento.dataset.id;
            const nombre = elemento.dataset.nombre;

            // Mostrar el nombre en el campo de búsqueda
            document.getElementById('buscar_cliente').value = nombre;

            // Guardar el ID en el campo oculto (igual que antes)
            document.getElementById('cliente_select').value = id;

            // Cerrar la lista
            document.getElementById('lista_clientes').style.display = 'none';
        }

        // Cerrar lista si se hace clic fuera
        document.addEventListener('click', function(e) {
            const buscador = document.getElementById('buscar_cliente');
            const lista = document.getElementById('lista_clientes');

            if (!buscador.contains(e.target) && !lista.contains(e.target)) {
                lista.style.display = 'none';
            }
        });

        // Estilos iniciales para los items
        document.addEventListener('DOMContentLoaded', function() {
            const items = document.querySelectorAll('.item-cliente');
            items.forEach(item => {
                item.style.padding = '10px 12px';
                item.style.cursor = 'pointer';
                item.style.borderBottom = '1px solid #444';
                item.onmouseover = function() {
                    this.style.background = '#3a3a5c';
                };
                item.onmouseout = function() {
                    this.style.background = 'transparent';
                };
            });
        });

        let adelantoAcumulado = 0;

        // Calcular saldo estimado
        function calcularSaldoEstimado() {
            const onzaCierre = parseFloat(document.getElementById('onza_cierre').value) || 0;
            const dolarCierre = parseFloat(document.getElementById('dolar_cierre').value) || 0;
            const descuento = parseFloat(document.getElementById('descuento').value) || 0;
            const finoTotalText = document.getElementById('fino_total').textContent;
            const finoTotal = parseFloat(finoTotalText) || 0;

            // Recalcular monto con precios de cierre
            const precioGramo = (onzaCierre / 31.1035) * dolarCierre * (1 - descuento / 100);
            const montoRecalculado = finoTotal * precioGramo;
            const saldo = montoRecalculado - adelantoAcumulado;

            document.getElementById('monto_recalculado').textContent = 'S/. ' + montoRecalculado.toFixed(2);
            document.getElementById('saldo_mostrar').textContent = 'S/. ' + saldo.toFixed(2);
        }

        // Registrar adelanto
        async function registrarAdelanto() {
            const monto = parseFloat(document.getElementById('nuevo_adelanto').value) || 0;
            const compraId = document.getElementById('compra_actual_id').value;

            if (!compraId) {
                alert('⚠️ Primero guarda la compra');
                return;
            }
            if (monto <= 0) {
                alert('⚠️ Ingresa un monto válido');
                return;
            }

            try {
                const res = await fetch('{{ route('compra.adelanto') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        compra_id: compraId,
                        monto_adelanto: monto
                    })
                });

                const data = await res.json();
                adelantoAcumulado = data.monto_adelanto;
                document.getElementById('adelanto_total').value = 'S/. ' + adelantoAcumulado.toFixed(2);
                document.getElementById('nuevo_adelanto').value = '';
                calcularSaldoEstimado();
                alert(data.mensaje);
            } catch (e) {
                alert('❌ Error al guardar adelanto');
            }
        }

        // Confirmar cierre
        function confirmarCierre() {
            const compraId = document.getElementById('compra_actual_id').value;
            if (!compraId) {
                alert('⚠️ Primero guarda la compra');
                return;
            }

            const onzaCierre = document.getElementById('onza_cierre').value;
            const dolarCierre = document.getElementById('dolar_cierre').value;
            const saldoEstimado = document.getElementById('saldo_mostrar').textContent;

            if (!confirm(
                    `🔒 CERRAR COMPRA?\n\nOnza cierre: ${onzaCierre}\nDólar cierre: ${dolarCierre}\nAdelanto: S/. ${adelantoAcumulado.toFixed(2)}\n${saldoEstimado}\n\n⚠️ Se recalcula todo con estos valores. ¿Continuar?`
                )) {
                return;
            }

            // Enviar formulario de cierre
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/compra/${compraId}/cerrar`;
            form.innerHTML = `
        @csrf
        <input type="hidden" name="onza_cierre" value="${onzaCierre}">
        <input type="hidden" name="dolar_cierre" value="${dolarCierre}">
    `;
            document.body.appendChild(form);
            form.submit();
        }

        // Recalcular al cambiar valores de cierre
        ['onza_cierre', 'dolar_cierre'].forEach(id => {
            const campo = document.getElementById(id);
            if (campo) campo.addEventListener('input', calcularSaldoEstimado);
        });

        // Mostrar sección de cierre si hay compra guardada
        document.addEventListener('DOMContentLoaded', () => {
            if (document.getElementById('compra_actual_id').value) {
                calcularSaldoEstimado();
            }
        });
    </script>
</body>

</html>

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
            padding: 60px 0 100px;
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
            padding: 0 15px;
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
            font-size: 10px;
            margin-top: 8px;
            text-transform: uppercase;
            text-align: center;
            letter-spacing: 2px;
        }

        input,
        select,
        textarea {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            border-radius: 8px !important;
            background-color: #2C2F33;
            color: #FFFFFF;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            border-radius: 8px !important;
            border: 2px solid #ffd700 !important;
        }

        .card {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 15px;
            /* 15 */
            margin-bottom: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            /*border: 1px solid rgba(255, 215, 0, 0.1);*/
            border: 1px solid rgb(237, 206, 54);
        }

        .card-detalle {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 5px;
            /* 15 */
            margin-bottom: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            /*border: 1px solid rgba(255, 215, 0, 0.1);*/
            border: 1px solid rgba(1, 251, 1, 0.901);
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
            background: #414148;
            /* #2a2a3c;*/
            /* border: 2px solid #ffd700;*/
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
            border-spacing: 1px;
            margin-top: 10px;
        }

        .tabla-detalle th {
            background: #33aef054;
            color: #ffd700;
            padding: 8px 6px;
            font-size: 0.8rem;
            text-align: center;
            border-radius: 5px;
        }

        .tabla-detalle td {
            padding: 1px;
            border: 1px solid rgba(120, 120, 120, 1);
            border-radius: 5px;
            /* blc 4 */
        }

        .tabla-detalle input {
            width: 100%;
            padding: 6px 2px;
            /* 8 y 6 */
            background: #2a2a3c;
            border: 1px solid #444;
            border-radius: 2px;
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

        .div-agregar-fila {
            display: flex;
            justify-content: center;
            margin: 5px 10px;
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
            font-size: 1rem;
            color: #ffd700;
        }

        .fila-total.verde {
            font-size: 1.2rem;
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

        /* ========== ESTILO PARA LA LISTA DE CLIENTES ========== */
        #lista_clientes {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        }

        .item-cliente {
            padding: 12px 16px;
            color: #ffffff;
            font-size: 0.95rem;
            cursor: pointer;
            border-bottom: 1px solid #3a3a5c;
            transition: all 0.2s ease;
        }

        /* Último elemento sin línea divisoria */
        .item-cliente:last-child {
            border-bottom: none;
        }

        /* Efecto al pasar el cursor */
        .item-cliente:hover {
            background: rgba(255, 215, 0, 0.15);
            color: #ffd700;
            padding-left: 20px;
        }






        /* para efecto de texto del titulo */
        a {
            text-decoration: none;
        }

        .top-section {
            background: linear-gradient(135deg, #03245b 10%, #053383 80%, #03245b 10%);
            margin-top: 10px;
            margin-bottom: 10px;
            font-size: 14px;
            padding: 10px 0px 10px 0px;
        }

        .bottom-section {
            background: #d4fef2;
        }

        .section h1 {
            font-size: 30px;
            font-weight: 600;
            text-transform: uppercase;
            text-align: center;
            font-family: 'Raleway', sans-serif !important;
        }

        .section p,
        .section a {
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            text-align: center;
            font-size: 10px;
        }

        .content-theme-dark h1 {
            color: #ffd700;
            text-shadow: 0 6px 6px rgba(4, 4, 4, 0.8);
        }

        .content-theme-dark p,
        .content-theme-dark a {
            color: #b5b3b3;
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
        <section class="section top-section">
            <div class="content-container content-theme-dark">
                <div class="content-inner">
                    <div class="content-center">
                        <h1>Compra Por Mayor</h1>
                        <div class="fecha-hora" id="fechaHora"></div>
                    </div>
                </div>
            </div>
        </section>


        {{-- MENSAJE DE ESTADO --}}
        <div id="mensaje" class="mensaje" style="display: none;"></div>

        {{-- FORMULARIO PRINCIPAL --}}
        @can('ver analisis')
            <form id="formCompra" action="{{ route('compra_mayors.guardar') }}" method="POST">
                @csrf
                {{-- ✅ Campos ocultos para asegurar que se envíen al guardar la compra blc --}}
                <input type="hidden" name="onza" id="onza_oculto">
                <input type="hidden" name="dolar" id="dolar_oculto">
                <input type="hidden" name="descuento" id="descuento_oculto">
                <input type="hidden" name="proconzaC" id="proconzaC_oculto">

                {{-- DATOS GENERALES --}}
                <div class="card">
                    <h2 class="card-title">Datos de la Compra</h2>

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
                                {{-- MENSAJE DE ERROR --}}
                                <span id="error-cliente"
                                    style="color:#ff6b6b; font-size:0.85rem; margin-top:5px; display:none;">
                                    ⚠️ Debes seleccionar un cliente
                                </span>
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
                            <label>Onza de apertura</label>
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
                            <label>Tipo de cambio</label>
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
                        <label>Notas</label>
                        <textarea name="obs" rows="2" placeholder="Notas opcionales..."></textarea>
                    </div>
                    <div class="toggle-group">
                        <label>Truncar decimales</label>

                        <div class="toggle active" id="truncado"
                            onclick="this.classList.toggle('active'); calcularTodoFilas()">
                        </div>
                    </div>
                </div>

                {{-- TABLA DE DETALLES --}}
                <div class="card-detalle">
                    <h2 class="card-title"> Detalle de Compra</h2>

                    <table class="tabla-detalle" id="tablaDetalles">
                        <thead>
                            <tr>
                                <th style="width:18%">Peso(g)</th>
                                <th style="width:16%">Ley</th>
                                <th style="width:18%">Fino</th>
                                {{-- <th style="width:18%">ProconzaC</th> --}}
                                <th style="width:22%">Total ($)</th>
                                <th style="width:6%"></th>
                            </tr>
                        </thead>
                        <tbody id="cuerpoTabla">
                            {{-- FILAS SE AGREGAN AQUÍ DINÁMICAMENTE --}}
                        </tbody>
                    </table>
                    <div class="div-agregar-fila">
                        <button type="button" class="btn-agregar-fila" onclick="agregarFila()">
                            ➕ Agregar fila
                        </button>
                    </div>
                    {{-- TOTALES --}}
                    <div class="fila-total">
                        <span class="etiqueta">Peso Total:</span>
                        <span class="valor" id="peso_total">0.00 g</span>
                    </div>
                    <div class="fila-total">
                        <span class="etiqueta">Fino Total:</span>
                        <span class="valor" id="fino_total">0.00 </span>
                    </div>
                    <div class="fila-total destacado">
                        <span class="etiqueta">Total USD:</span>
                        <span class="valor destacado" id="monto_total">$ 0.00</span>
                    </div>
                    <div class="fila-total destacado">
                        <span class="etiqueta">Tipo de cambio:</span>
                        <span class="valor destacado" id="tipo_cambio">0.00</span>
                    </div>
                    <div class="fila-total verde">
                        <span class="etiqueta">Total PEN:</span>
                        <span class="valor verde" id="monto_totalPEN">$ 0.00</span>
                    </div>
                </div>

                @can('crear analisis')
                    <button type="submit" class="btn-guardar">💾 GUARDAR COMPRA</button>
                @endcan

            </form>
        @endcan

        <div class="copy-right">
            <span>© Bashio Luke | Gracias por su preferencia</span>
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




    <script>
        // ==============================================
        // 🔢 FECHA Y HORA — PRIMERO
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
        // 📋 TABLA DINÁMICA — FUNCIONES ANTES QUE NADA
        // ==============================================
        let contadorFilas = 0;

        // ✅ ESTA FUNCIÓN DEBE ESTAR AQUÍ, ARRIBA DE TODO
        function agregarFila() {
            const tbody = document.getElementById('cuerpoTabla');
            const fila = document.createElement('tr');
            fila.setAttribute('data-fila', ++contadorFilas);
            fila.innerHTML = `
        <td>
            <input type="number" name="detalles[${contadorFilas}][peso]" 
                   class="input-peso" step="0.01" placeholder='0.0' required oninput="calcularFila(this)">
        </td>
        <td>
            <input type="number" name="detalles[${contadorFilas}][ley]" 
                   class="input-ley" step="0.0001" placeholder='0.0' required oninput="calcularFila(this)">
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

        const truncar = (num, decimales = 0) => {
            const f = Math.pow(10, decimales);
            return Math.trunc(num * f) / f;
        };
        const redondear = (num, decimales = 0) => {
            const f = Math.pow(10, decimales);
            return Math.round(num * f) / f;
        };

        function calcularFila(input) {
            if (!input) return;
            const fila = input.closest('tr');
            if (!fila) return;

            const truncado = document.getElementById('truncado').classList.contains('active');
            const peso = parseFloat(fila.querySelector('.input-peso')?.value) || 0;
            let ley = parseFloat(fila.querySelector('.input-ley')?.value) || 0;
            if (ley >= 1) ley /= 100;

            const onza = parseFloat(document.getElementById('onza')?.value) || 0;
            const dolar = parseFloat(document.getElementById('dolar')?.value) || 0;
            const descuento = parseFloat(document.getElementById('descuento')?.value) || 0;

            let fino = peso * ley;
            /* const precioGramo = (onza / 31.1035) * dolar * (1 - descuento / 100); */
            let proconza = (onza / 31.1035) * (1 - descuento / 100);


            if (truncado) {
                fino = truncar(fino, 2); /*fino = truncar(fino, 2); */
                proconza = truncar(proconza, 2);

            }

            let subtotal = fino * proconza;

            if (truncado) {

                subtotal = redondear(subtotal, 2);

            }
            const finoEl = fila.querySelector('.input-fino');
            const subEl = fila.querySelector('.input-subtotal');
            if (finoEl) finoEl.value = fino.toFixed(2);
            if (subEl) subEl.value = subtotal.toFixed(2);

            calcularTotales();
        }

        function calcularTotales() {
            const dolar = parseFloat(document.getElementById('dolar')?.value) || 0;
            const filas = document.querySelectorAll('#cuerpoTabla tr');
            let pesoTotal = 0,
                finoTotal = 0,
                montoTotal = 0,
                montoTotalPEN = 0;
            filas.forEach(fila => {
                pesoTotal += parseFloat(fila.querySelector('.input-peso').value) || 0;
                finoTotal += parseFloat(fila.querySelector('.input-fino').value) || 0;
                montoTotal += parseFloat(fila.querySelector('.input-subtotal').value) || 0;
            });
            montoTotalPEN = montoTotal * dolar;
            document.getElementById('peso_total').textContent = pesoTotal.toFixed(2) + ' g';
            document.getElementById('fino_total').textContent = finoTotal.toFixed(2);
            document.getElementById('monto_total').textContent = '$ ' + montoTotal.toFixed(2);
            document.getElementById('tipo_cambio').textContent = '$ ' + dolar.toFixed(2);
            document.getElementById('monto_totalPEN').textContent = 'S/. ' + montoTotalPEN.toFixed(2);
        }

        function calcularTodoFilas() {
            document.querySelectorAll('#cuerpoTabla .input-peso').forEach(input => calcularFila(input));
        }

        // ==============================================
        // 🔄 SINCRONIZAR VALORES
        // ==============================================
        function sincronizarValores() {
            document.getElementById('onza_oculto').value = document.getElementById('onza').value;
            document.getElementById('dolar_oculto').value = document.getElementById('dolar').value;
            document.getElementById('descuento_oculto').value = document.getElementById('descuento').value;
            document.getElementById('proconzaC_oculto').value = document.getElementById('proconzaC').value;
        }

        ['onza', 'dolar', 'descuento', 'proconzaC'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', () => {
                sincronizarValores();
                calcularTodoFilas();
            });
        });

        // ==============================================
        // 🔄 ACTUALIZAR PROCONZA
        // ==============================================
        function actualizarProconza() {
            const onza = parseFloat(document.getElementById('onza').value) || 0;
            const descuento = parseFloat(document.getElementById('descuento').value) || 0;
            let proconza = (onza / 31.1035) * (1 - descuento / 100);
            proconza = Math.floor(proconza * 100) / 100;
            document.getElementById('proconzaC').value = proconza;
            const oculto = document.getElementById('proconzaC_oculto');
            if (oculto) oculto.value = proconza;
        }

        ['onza', 'descuento'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', actualizarProconza);
        });

        // ==============================================
        // ⏱️ AUTO-GUARDADO
        // ==============================================
        let temporizador;

        function guardarCambiosOnza() {
            const onza = document.getElementById('onza').value;
            const dolar = document.getElementById('dolar').value;
            const descuento = document.getElementById('descuento').value;
            if (!onza || !dolar || !descuento) return;

            const estado = document.getElementById('estado_guardado');
            estado.style.display = 'block';

            fetch('{{ route('guardar.valores') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        onza,
                        dolar,
                        descuento
                    })
                })
                .then(res => res.json())
                .then(() => {
                    estado.textContent = '✅ Autoguardado';
                    estado.style.color = '#facc15';
                    setTimeout(() => estado.style.display = 'none', 1500);
                })
                .catch(() => {
                    estado.textContent = '⚠️ Error al guardar';
                    estado.style.color = '#ef4444';
                });
        }

        ['onza', 'dolar', 'descuento'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', () => {
                clearTimeout(temporizador);
                temporizador = setTimeout(guardarCambiosOnza, 600);
            });
        });

        // ==============================================
        // 🚀 INICIALIZAR — AL FINAL
        // ==============================================
        document.addEventListener('DOMContentLoaded', () => {
            mostrarFechaHora();
            agregarFila(); // ✅ AQUÍ YA EXISTE LA FUNCIÓN
            sincronizarValores();
            actualizarProconza();

            setTimeout(() => {
                calcularTotales();
                const primeraFila = document.querySelector('#cuerpoTabla .input-peso');
                if (primeraFila) calcularFila(primeraFila);
            }, 50);
        });

        // ==============================================
        // 🔍 BUSCAR CLIENTE
        // ==============================================
        document.getElementById('buscar_cliente').addEventListener('focus', () => {
            document.getElementById('lista_clientes').style.display = 'block';
        });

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

            if (!hayCoincidencias && texto) {
                lista.innerHTML =
                    '<li style="padding:10px; color:#888; text-align:center;">No se encontraron clientes</li>';
            }
            if (!texto) restaurarLista();
        }

        function restaurarLista() {
            const lista = document.getElementById('lista_clientes');
            const clientes = @json($clientes);
            lista.innerHTML = '';
            clientes.forEach(c => {
                const li = document.createElement('li');
                li.className = 'item-cliente';
                li.dataset.id = c.id;
                li.dataset.nombre = c.nombres;
                li.textContent = c.nombres;
                li.style.padding = '10px 12px';
                li.style.cursor = 'pointer';
                li.style.borderBottom = '1px solid #444';
                li.onclick = function() {
                    seleccionarCliente(this);
                };
                li.onmouseover = function() {
                    this.style.background = '#3a3a5c';
                };
                li.onmouseout = function() {
                    this.style.background = 'transparent';
                };
                lista.appendChild(li);
            });
        }

        function seleccionarCliente(elemento) {
            document.getElementById('buscar_cliente').value = elemento.dataset.nombre;
            document.getElementById('cliente_select').value = elemento.dataset.id;
            document.getElementById('lista_clientes').style.display = 'none';
            // Quitar error si hay
            document.getElementById('buscar_cliente').style.border = '2px solid #ffd700';
            document.getElementById('error-cliente').style.display = 'none';
        }

        document.addEventListener('click', e => {
            const buscador = document.getElementById('buscar_cliente');
            const lista = document.getElementById('lista_clientes');
            if (!buscador?.contains(e.target) && !lista?.contains(e.target)) {
                lista.style.display = 'none';
            }
        });

        // ==============================================
        // ✅ VALIDACIÓN DE ENVÍO — ÚNICO
        // ==============================================
        document.getElementById('formCompra').addEventListener('submit', function(e) {
            e.preventDefault();

            const clienteId = document.getElementById('cliente_select').value;
            const mensaje = document.getElementById('mensaje');
            const btn = this.querySelector('button[type="submit"]');
            const filas = document.querySelectorAll('#cuerpoTabla tr');

            // 🔴 Validar cliente
            if (!clienteId) {
                mensaje.style.display = 'block';
                mensaje.className = 'mensaje error';
                mensaje.textContent = '⚠️ Debes seleccionar un cliente';
                document.getElementById('buscar_cliente').style.border = '2px solid #ff6b6b';
                document.getElementById('error-cliente').style.display = 'block';
                document.getElementById('buscar_cliente').focus();
                return false;
            }

            // 🔴 Validar filas
            if (filas.length === 0) {
                mensaje.style.display = 'block';
                mensaje.className = 'mensaje error';
                mensaje.textContent = '⚠️ Agrega al menos un detalle de compra';
                return false;
            }

            // ✅ Todo OK
            mensaje.style.display = 'block';
            mensaje.className = 'mensaje exito';
            mensaje.textContent = '⏳ Guardando compra...';
            btn.disabled = true;
            btn.textContent = 'Guardando...';
            sincronizarValores();

            this.submit(); // ✅ Enviar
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
</body>

</html>

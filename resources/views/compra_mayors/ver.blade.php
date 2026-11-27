<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Compra - BUY BLC</title>
    {{-- Mismo CSS que tu vista principal --}}
    <style>
        /* Copia aquí el mismo estilo de compraMayor.blade.php */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            padding: 60px 0 100px;
            color: #fff;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            /*font-family: system-ui;*/
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
        }

        .card {
            background: #1e1e2f;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid rgb(237, 206, 54);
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

        h1,
        h2 {
            color: #ffd700;
            margin-bottom: 15px;
        }

        .fila {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #333;
        }

        .fila-total {
            display: flex;
            justify-content: space-between;
            padding: 12px;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .span-label {
            font-weight: normal;
        }

        .montoUSD {
            color: #ffd700;
            font-size: 1rem;
        }

        .dolar {
            color: #ffd700;
            font-size: 1rem;
        }

        .montoPEN {
            color: #00ff88;
            font-size: 1.1rem;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 10px;
            text-align: right;
            border: 1px solid #33aef054;

        }

        th {
            color: #ffd700;
            background: #33aef054;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ffd700;
            color: #000;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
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
    @can('ver analisis')
        <div class="container">
            <section class="section top-section">
                <div class="content-container content-theme-dark">
                    <div class="content-inner">
                        <div class="content-center">
                            <h1>Compra Registrada</h1>

                            <p>Puede registrar un adelanto o cerrar la operación</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- MENSAJE DE ÉXITO --}}
            @if (session('mensaje'))
                <div style="background:#00ff8822; color:#00ff88; padding:12px; border-radius:8px; margin-bottom:15px;">
                    {{ session('mensaje') }}
                </div>
            @endif

            {{-- DATOS GENERALES --}}
            <div class="card">
                <h2>Datos de la Compra</h2>
                <div class="fila"><strong>Cliente:</strong> <span>{{ $compraMayor->cliente->nombres }}</span></div>
                <div class="fila"><strong>Fecha:</strong> <span>{{ $compraMayor->fecha_operacion }}</span></div>
                <div class="fila"><strong>Onza apertura (USD):</strong>
                    <span>${{ number_format($compraMayor->onza_inicio, 2) }}</span>
                </div>
                <div class="fila"><strong>Tipo de Cambio:</strong> <span>S/.
                        {{ number_format($compraMayor->dolar, 2) }}</span></div>
                <div class="fila"><strong>Descuento:</strong>
                    <span>{{ number_format($compraMayor->descuento, 2) }}%</span>
                </div>
                <div class="fila"><strong>Estado:</strong> <span>{{ ucfirst($compraMayor->estado) }}</span></div>
                @if ($compraMayor->obs)
                    <div class="fila"><strong>Observaciones:</strong> <span>{{ $compraMayor->obs }}</span></div>
                @endif
            </div>

            {{-- DETALLES --}}
            <div class="card">
                <h2>Detalle de Compra</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Peso(g)</th>
                            <th>Ley</th>
                            <th>Fino</th>
                            <th>Total($)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($compraMayor->detalles as $det)
                            <tr>
                                <td>{{ number_format($det->peso, 2) }}</td>
                                <td>{{ number_format($det->ley, 4) }}</td>
                                <td>{{ number_format($det->fino, 2) }}</td>
                                <td>{{ number_format($det->sub_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="fila-total">
                    <span class="span-label">Peso Total:</span>
                    <span>{{ number_format($compraMayor->peso_total, 2) }} g</span>
                </div>
                <div class="fila-total">
                    <span class="span-label">Fino Total:</span>
                    <span>{{ number_format($compraMayor->fino_total, 2) }} </span>
                </div>
                <div class="fila-total montoUSD">
                    <span class="span-label">Total USD:</span>
                    <span>$ {{ number_format($compraMayor->monto_final, 2) }}</span>
                </div>
                <div class="fila-total montoUSD">
                    <span class="span-label">Tipo de cambio:</span>
                    <span>S/. {{ number_format($compraMayor->dolar, 2) }}</span>
                </div>
                <div class="fila-total montoPEN">
                    <span class="span-label">Total PEN:</span>
                    <span>S/. {{ number_format($compraMayor->monto_final * $compraMayor->dolar, 2) }}</span>
                </div>
            </div>

            {{-- TUS DATOS EXISTENTES SE MANTIENEN ARRIBA --}}

            {{-- 💰 SECCIÓN DE ADELANTO Y CIERRE --}}
            <div class="card"
                style="border-color: #00ff88; margin-top: 25px; border: 2px solid #00ff88; border-radius: 16px; padding: 20px; background: #1a1a2e;">
                <h2 style="color: #ffd700; font-size: 1.2rem; margin-bottom: 20px;">Gestión de Compra</h2>

                {{-- SOLO SI ESTÁ ABIERTA — Mostrar adelantos y cierre --}}
                @if ($compraMayor->estado === 'aperturado')
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                        <div>
                            <label style="color: #ccc; font-size: 0.9rem;">Nuevo Adelanto (S/.)</label>
                            <input type="number" id="nuevo_adelanto" step="0.01" placeholder="0.00"
                                style="width: 100%; padding: 10px; background: #2a2a3c; border: 2px solid #ffd700; border-radius: 10px; color: #fff; margin-top: 5px; font-size: 0.9rem;">
                            <button type="button" onclick="registrarAdelanto({{ $compraMayor->id }})"
                                style="width: 100%; padding: 10px; margin-top: 8px; background: linear-gradient(90deg, #22c55e, #16a34a); border: none; border-radius: 10px; color: white;  cursor: pointer;">
                                ➕ Registrar Adelanto
                            </button>
                        </div>
                        <div>
                            <label style="color: #ccc; font-size: 0.9rem;">Adelanto Acumulado</label>
                            <input type="text" value="S/. {{ number_format($compraMayor->monto_adelanto, 2) }}" readonly
                                style="width: 100%; padding: 10px; background: #12121f; border: 2px solid #ffd700; border-radius: 10px; color: #ffd700; font-weight: bold; margin-top: 5px; font-size: 1rem; font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;">
                        </div>
                    </div>

                    <hr style="border: none; border-top: 1px dashed #ffd700; margin: 20px 0;">

                    <p style="color: #888; font-size: 0.85rem; margin-bottom: 15px;">
                        ⚠️ Al cerrar se recalcula TODO con el valor de Onza y Dólar del momento
                    </p>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div>
                            <label style="color: #ccc; font-size: 0.9rem;">Onza al Cierre</label>
                            <input type="number" id="onza_cierre" step="0.01" value="{{ $compraMayor->onza_inicio }}"
                                style="width: 100%; padding: 10px; background: #2a2a3c; border: 2px solid #ffd700; border-radius: 10px; color: #fff; margin-top: 5px; font-size: 0.9rem;">
                        </div>
                        <div>
                            <label style="color: #ccc; font-size: 0.9rem;">Dólar al Cierre</label>
                            <input type="number" id="dolar_cierre" step="0.01" value="{{ $compraMayor->dolar }}"
                                style="width: 100%; padding: 10px; background: #2a2a3c; border: 2px solid #ffd700; border-radius: 10px; color: #fff; margin-top: 5px; font-size: 0.9rem;">
                        </div>
                    </div>

                    <div style="background: #2a2a3c; padding: 15px; border-radius: 12px; margin-bottom: 15px;">
                        <div
                            style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #444;">
                            <span style="color: #ccc;">Monto Recalculado:</span>
                            <span style="color: #fff; font-weight: bold;" id="monto_recalculado">$
                                {{ number_format($compraMayor->monto_final, 2) }}</span>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #444;">
                            <span style="color: #ccc;">Adelanto:</span>
                            <span style="color: #ccc; font-size: 1rem;">- S/.
                                {{ number_format($compraMayor->monto_adelanto, 2) }}</span>
                            <span style="color: #ff6b6b; font-weight: bold;" id="adelanto-dolar">- $
                                {{ number_format($compraMayor->monto_adelanto / $compraMayor->dolar, 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px 0 0; font-size: 1rem;">
                            <span style="color: #ffd700; ">Saldo en USD:</span>
                            <span style="color: #ffd700; font-weight: bold;" id="saldo_mostrar">$
                                {{ number_format($compraMayor->monto_saldo, 2) }}</span>

                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 12px 0 0; font-size: 1.1rem;">
                            <span style="color: #00ff88; ">Saldo en PEN:</span>
                            <span style="color: #00ff88; font-weight: bold;" id="saldo_mostrarPEN">S/.
                                {{ number_format($compraMayor->monto_saldo, 2) }}</span>
                        </div>
                    </div>

                    <button type="button" onclick="confirmarCierre({{ $compraMayor->id }})"
                        style="width: 100%; padding: 14px; background: linear-gradient(90deg, #00ff88, #00cc6a); border: none; border-radius: 12px; color: #000; font-weight: bold; font-size: 1rem; cursor: pointer;">
                        CERRAR COMPRA — Imprimir Comprobante
                    </button>
                @else
                    {{-- SI YA ESTÁ CERRADA — Mostrar resumen y botón de comprobante --}}
                    <div
                        style="text-align: center; padding: 15px; background: #00ff8815; border-radius: 12px; margin-bottom: 15px;">
                        <p style="color: #00ff88; font-weight: bold; font-size: 1.1rem;">✅ COMPRA CERRADA</p>
                        <p style="color: #ccc; font-size: 0.9rem; margin-top: 5px;">Onza cierre:
                            {{ $compraMayor->onza_cierre }}</p>
                        <p style="color: #ffd700; font-weight: bold; font-size: 1.2rem; margin-top: 10px;">Saldo: S/.
                            {{ number_format($compraMayor->monto_saldo, 2) }}</p>
                    </div>
                    <a href="{{ route('compra_mayors.comprobante', $compraMayor) }}" target="_blank"
                        style="display: block; text-align: center; padding: 14px; background: linear-gradient(90deg, #3b82f6, #2563eb); border-radius: 12px; color: white; font-weight: bold; text-decoration: none;">
                        Abrir Comprobante para Imprimir
                    </a>
                @endif
            </div>

            <a href="{{ route('compra_mayors.crear') }}" class="btn">➕ Nueva Compra</a>
        </div>
    @endcan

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


</body>
<script>
    let montoFinal = {{ $compraMayor->monto_final }};
    let adelantoAcumulado = {{ $compraMayor->monto_adelanto }};
    let dolar = {{ $compraMayor->dolar }};

    const truncar = (num, decimales = 0) => {
        const f = Math.pow(10, decimales);
        return Math.trunc(num * f) / f;
    };

    function calcularSaldoEstimado() {
        const onzaCierre = parseFloat(document.getElementById('onza_cierre')?.value) || 0;
        const dolarCierre = parseFloat(document.getElementById('dolar_cierre')?.value) || 0;
        const descuento = {{ $compraMayor->descuento }};
        const finoTotal = {{ $compraMayor->fino_total }};

        let proconza = (onzaCierre / 31.1035) * (1 - descuento / 100);
        proconza = truncar(proconza, 2);


        const montoRecalculado = finoTotal * proconza;
        let saldo = montoRecalculado - (adelantoAcumulado / dolarCierre);
        let saldoPEN = (montoRecalculado * dolarCierre) - adelantoAcumulado;
        let adelantoAcumuladoDolar = (adelantoAcumulado / dolarCierre);


        const elemRecal = document.getElementById('monto_recalculado');
        const elemSaldo = document.getElementById('saldo_mostrar');
        const elemSaldoPEN = document.getElementById('saldo_mostrarPEN');
        const adelantoDolar = document.getElementById('adelanto-dolar');
        if (elemRecal) elemRecal.textContent = '$ ' + montoRecalculado.toFixed(2);
        if (elemSaldo) elemSaldo.textContent = '$ ' + saldo.toFixed(2);
        if (elemSaldoPEN) elemSaldoPEN.textContent = 'S/. ' + saldoPEN.toFixed(2);
        if (adelantoDolar) adelantoDolar.textContent = '$ ' + adelantoAcumuladoDolar.toFixed(2);
    }

    async function registrarAdelanto(compraId) {
        const monto = parseFloat(document.getElementById('nuevo_adelanto').value) || 0;
        if (monto <= 0) {
            alert('⚠️ Ingresa un monto válido');
            return;
        }

        try {
            const res = await fetch(`/compra-mayor/${compraId}/adelanto`, {

                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    monto_adelanto: monto
                })
            });
            const data = await res.json();
            alert(data.mensaje);
            location.reload(); // Recargar para mostrar el nuevo acumulado
        } catch (e) {
            alert('❌ Error al guardar adelanto');
        }
    }

    function confirmarCierre(compraId) {
        const onzaCierre = document.getElementById('onza_cierre').value;
        const dolarCierre = document.getElementById('dolar_cierre').value;

        if (!confirm(
                `🔒 ¿CERRAR COMPRA?\n\nOnza al cierre: ${onzaCierre}\nDólar al cierre: ${dolarCierre}\nAdelanto: S/. ${adelantoAcumulado.toFixed(2)}\n\n⚠️ Una vez cerrada NO se puede modificar.\n¿Continuar?`
            )) {
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/compra-mayor/${compraId}/cerrar`;
        form.innerHTML = `
        @csrf
        <input type="hidden" name="onza_cierre" value="${onzaCierre}">
        <input type="hidden" name="dolar_cierre" value="${dolarCierre}">
        `;
        document.body.appendChild(form);
        form.submit();
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById('onza_cierre')) {
            ['onza_cierre', 'dolar_cierre'].forEach(id => {
                document.getElementById(id).addEventListener('input', calcularSaldoEstimado);
            });
            calcularSaldoEstimado();
        }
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

</html>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    {{-- 🔑 ETIQUETA ESENCIAL PARA MÓVIL --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante - Compra #{{ $compraMayor->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: sans-serif;
            padding: 20px 12px;
            /* Menos relleno en bordes */
            background: #f5f5f5;
            min-height: 100vh;
        }

        .comprobante {
            max-width: 420px;
            /* Un poco más amplio */
            width: 100%;
            margin: 0 auto;
            background: white;
            padding: 25px 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            font-size: 1.3rem;
        }

        .numero {
            text-align: center;
            color: #666;
            margin: 8px 0 10px;
            font-size: 0.9rem;
        }

        .row-two {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .fila {
            display: flex;
            margin: 0 5px;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: px solid #ddd;
            /*flex-wrap: wrap;*/
            /* Permite saltar a línea */
            gap: 1px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }

        .fila span:first-child {
            color: #555;
        }

        .fila span:last-child {
            font-weight: 600;
            text-align: right;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            gap: 1px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }

        th,
        td {
            padding: 5px;
            text-align: right;
            border: 1px solid #95969754;
            /*border-bottom: 1px solid #333;*/
        }

        th {
            color: #555;
            background: #95969754;
        }

        .saldo {
            font-size: 1.1rem;
            font-weight: bold;
            color: #2563eb;
            margin-top: 10px;
            border-bottom: none;
            padding-top: 12px;
            border-top: 2px dashed #ddd;
        }



        .estado {
            text-align: center;
            background: #dcfce7;
            color: #166534;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            margin: 20px 0;
        }

        h4 {
            margin: 12px 0 8px;
            color: #444;
            font-size: 1rem;
        }

        .botones {
            margin-top: 5px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-imprimir {
            width: 70%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
        }

        .btn-imprimir:hover {
            background: #1d4ed8;
        }

        .btn-cancelar {
            width: 30%;
            padding: 14px;
            background: linear-gradient(90deg, #ffd700, #f59e0b);
            color: #333;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
        }

        .btn-cancelar:hover {
            background: linear-gradient(90deg, #bda101, #b77708);
        }

        .pie {
            text-align: center;
            font-size: 0.8rem;
            color: #888;
            margin-top: 20px;
        }

        /* ========== MÓVIL — AJUSTES ========== */
        @media (max-width: 480px) {
            body {
                padding: 5px 2px;
            }

            .comprobante {
                padding: 10px 8px;
            }

            h2 {
                font-size: 1.15rem;
            }

            .fila {
                /* flex-direction: column;*/
                /* Etiqueta arriba, valor abajo. 986692202 */
                padding: 10px 0;
                gap: 0px;
                font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;

            }

            .fila span:last-child {
                text-align: left;
                font-weight: bold;
                font-size: 1rem;

            }

            .saldo {
                font-size: 1.15rem;
            }
        }

        /* ========== IMPRESIÓN OCULTA ENCABEZADO Y PIE DE PAGINA ========== */
        @media print {
            @page {
                margin: 0;
                /* Quita margen donde aparecen los datos del navegador */
            }

            body {
                margin: 1.5cm;
                /* Deja margen interno para que no quede pegado al borde */
                background: white;
                padding: 0;
            }

            .comprobante {
                box-shadow: none;
                margin: 0;
                border-radius: 0;
                padding: 20px;
            }

            .estado {
                display: none;
            }

            .btn-imprimir {
                display: none;
            }

            .btn-cancelar {
                display: none;
            }

            /* Ocultar URL de la esquina inferior */
            a[href]::after {
                content: none !important;
            }

            /* Ocultar número de página / ruta si aparece */
            .url-pagina,
            .page-number {
                display: none !important;
            }

            /* Si tienes la URL al final de la página, ocúltala */
            footer,
            .pie-sistema {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="comprobante">
        <h2>COMPROBANTE DE COMPRA</h2>
        <p class="numero">N° {{ str_pad($compraMayor->id, 6, '0', STR_PAD_LEFT) }}</p>

        <div class="fila">
            <span>Cliente:</span>
            <span>{{ $compraMayor->cliente->nombres }}</span>
        </div>
        <div class="row-two">
            <div class="fila">
                <span>Fecha C.:</span>
                <span>{{ $compraMayor->updated_at->format('d-m-Y') }}</span>
            </div>
            <div class="fila">
                <span>Onza C.:</span>
                <span>{{ $compraMayor->onza_cierre ?? '—' }}</span>
            </div>
        </div>
        <div class="row-two">
            <div class="fila">
                <span>Prc. Onza:</span>
                <span>{{ number_format($compraMayor->proconzaC, 2) }} </span>
            </div>
            <div class="fila">
                <span>Desct.:</span>
                <span> {{ number_format($compraMayor->descuento, 2) }}</span>
            </div>
        </div>
        <h4>Detalle de Compra</h4>
        <table>
            <thead>
                <tr>
                    <th>Peso(g)</th>
                    <th>Ley</th>
                    <th>Fino</th>
                    <th>Sub total($)</th>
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
        {{-- <h4>Resumen:</h4> --}}
        <div class="fila">
            <span>Monto Total en USD:</span>
            <span>$ {{ number_format($compraMayor->monto_final, 2) }}</span>
        </div>
        <div class="fila">
            <span>Tipo de cambio:</span>
            <span>S/. {{ number_format($compraMayor->dolar, 2) }}</span>
        </div>
        <div class="fila">
            <span>Monto total en PEN:</span>
            <span>S/. {{ number_format($compraMayor->monto_final * $compraMayor->dolar, 2) }}</span>
        </div>
        <div class="fila" style="color:#ef4444;">
            <span>Adelanto:</span>
            <span>- S/. {{ number_format($compraMayor->monto_adelanto, 2) }}</span>
        </div>
        <div class="fila saldo">
            <span>SALDO A PAGAR:</span>
            <span>S/. {{ number_format(($compraMayor->monto_final * $compraMayor->dolar)-$compraMayor->monto_adelanto, 2) }}</span>
        </div>

        <div class="estado">✅ COMPRA CERRADA</div>

        <p class="pie">Gracias por su preferencia</p>



        <div class="botones">
            <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir Comprobante</button>
            <div style="text-align: center;" class="btn-cancelar">
                <a href="{{ route('compra_mayors.index') }}"
                  style="display: inline-block; text-decoration: none; " >
                    Volver
                </a>
            </div>


        </div>
    </div>
</body>

</html>

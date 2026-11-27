<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        /*
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        */
            @page {
                /*size: 80mm auto;
                margin: 0;*/

                size: 80mm 90mm !important;
                /* ✅ Tamaño ticket exacto: ancho x alto size: 78mm 130mm; */
                margin: 4mm;
            }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family:  Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        body {
            background: #fff;
            color: #000;
            padding: 4mm;
            font-size: 14px;
            line-height: 1.6;
        }

        .linea-punteada {
            border-bottom: 1px dashed #333;
            margin: 6px 0;
        }

        .centrado {
            text-align: center;
            margin: 10px 0;
        }

        .centrado h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 4px;
        }

        .centrado .fecha {
            font-size: 11px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0;
        }

        td {
            padding: 3px 0;
            font-size: 14px;
        }

        td:last-child {
            text-align: right;
        }

        .total-fila td {
            border-top: 1px dashed #333;
            padding-top: 10px;
            font-weight: bold;
            font-size: 16px;
        }

        .pie {
            border-top: 1px dashed #333;
            margin-top: 15px;
            text-align: center;
            font-size: 11px;
            color: #666;
        }

        .pie p {
            margin: 2px 0;
        }
    </style>
</head>

<body>

    <div class="centrado">
        <h2>{{ $cliente }}</h2>
        <div class="fecha">{{ $fecha }}</div>
    </div>

    <div class="linea-punteada"></div>

    <table>
        <tr>
            <td>Peso en gramos:</td>
            <td>{{ $peso }}</td>
        </tr>
        <tr>
            <td>Precio por gramo:</td>
            <td>{{ $precio_gramo }}</td>
        </tr>
        <tr class="total-fila">
            <td>TOTAL A PAGAR:</td>
            <td>{{ $total }}</td>
        </tr>
    </table>

    <div class="pie">
        <p>¡Gracias por su preferencia!</p>
        <p><strong>BUY BLC</strong></p>
    </div>

</body>

</html>


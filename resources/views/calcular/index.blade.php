<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BUY BLC - Calculadora</title>
    <!-- Estilos necesarios modal 2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css?family=Raleway:700,900');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            padding: 60px 0px 100px 0px;
            color: #fff;
        }



        /* CORRECCIÓN DEFINITIVA - Autocompletado en fondo oscuro */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active,
        input:-internal-autofill-selected {
            transition: background-color 0s 600000s, color 0s 600000s !important;
        }

        .container {
            max-width: 420px;
            margin: 0 auto;
            padding: 0 6px;
        }

        /* ========== CABECERA FIJA ========== */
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

        .btn-d {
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

        .btn-d:hover {
            background: linear-gradient(90deg, #bda101, #b77708);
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


        /* Tarjeta de resultados */
        .cliente-card {

            background: #1e1e2f;
            border-radius: 20px;
            padding: 8px 15px 1px;
            margin-bottom: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);


            outline: 1.5px solid transparent;
            outline-offset: 0;
            background-clip: padding-box;
            position: relative;

        }

        .cliente-card::before {
            content: '';
            position: absolute;
            inset: -1.5px;
            /* Grosor del borde */
            border-radius: inherit;
            background: linear-gradient(71deg, #4c4601, #9f8701, #ffd700);
            z-index: -1;
        }

        .input-cliente {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .input-cliente label {
            color: #ccc;
            white-space: nowrap;
        }

        .input-cliente input {
            flex: 1;
            padding: 8px 10px;
            /*background: #2a2a3c;*/
            background-color: #3f4a57;
            /* border: 2px solid #ffd700; */
            border-radius: 12px;
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s;
            height: 40px;
        }

        .sin-resultados {
            padding: 10px 12px;
            color: #888;
            text-align: center;
            background: #2a2a3c;
            border-bottom: 1px solid #444;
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

        .span-cliente {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 50px;
        }

        .card {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 15px 15px 5px;
            margin-bottom: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            /*border: 1px solid rgba(218, 220, 218, 0.457);*/

            outline: 1.5px solid transparent;
            outline-offset: 0;
            background-clip: padding-box;
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            inset: -1.5px;
            /* Grosor del borde */
            border-radius: inherit;
            background: linear-gradient(71deg, #4c4601, #9f8701, #ffd700);
            z-index: -1;
        }

        .card-title {
            font-size: 1.1rem;
            color: #ffd700;
            margin: 10px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cardDesplegable {
            padding: 0 0 10px;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #ccc;
            font-size: 0.9rem;
        }

        .input-group input {
            width: 100%;
            padding: 8px 10px;
            background: #414148;
            /*  #2a2a3c; */
            /* border: 2px solid #ffd700;*/
            border-radius: 12px;
            color: #cdc7c7;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s;
        }

        .input-group input:focus {
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2);
        }

        .row-two {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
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

        /* Tarjeta de resultados */
        .result-card {
            background: #1e1e2f;
            border-radius: 20px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            /*border: 1px solid rgb(1, 255, 65);*/

            outline: 2px solid transparent;
            outline-offset: 0;
            background-clip: padding-box;
            position: relative;
        }

        .result-card::before {
            content: '';
            position: absolute;
            inset: -2px;
            /* Grosor del borde */
            border-radius: inherit;
            background: linear-gradient(71deg, #024f4e, #024f4e, #4cf643);
            z-index: -1;
        }

        .result-title {
            font-size: 1.3rem;
            color: #ffd700;
            margin-bottom: 20px;
            text-align: center;
        }

        .fila {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .fila:last-child {
            border-bottom: none;
        }

        .fila.total {
            font-size: 1.4rem;
            font-weight: 700;
            color: #00ff88;
            padding-top: 15px;
            margin-top: 5px;
            border-bottom: none;
        }

        .fila.destacado {
            color: #ffd700;
        }

        .fila.usd {
            color: #8ab4f8;
        }

        .btn-imprimir {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #ffd700, #ffd700);
            color: #000;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 15px;
            transition: transform 0.2s;
        }

        .btn-imprimir:active {
            transform: scale(0.98);
        }

        .copy-right {
            color: #ccc;
            font-size: 0.70rem;
            margin-top: 8px;
            text-align: center;
        }



        /* Tarjeta desplegable */
        .cardDesplegable {
            border-radius: 20px;
            padding-bottom: 10px;
            position: relative;
            transition: max-height 0.3s ease, padding 0.3s ease;
            max-height: 400px;
            overflow: hidden;
            margin-bottom: 10px;
            background: #1e1e2f;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 215, 0, 0.1);
        }

        .cardDesplegable:has(.toggle-checkbox:checked) {
            max-height: 66px;
        }

        .cardDesplegable:has(.toggle-checkbox:checked) .content-body {
            opacity: 0;
            max-height: 0;
            overflow: hidden;
        }

        /*
        .cardDesplegable .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 15px;
        }
        */
        .close {
            border: 2px solid #979595;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .close:hover {
            background-color: #ffd700;
            border-color: #ffd700;
        }

        .toggle-checkbox {
            display: none;
        }

        .close-icon {
            width: 18px;
            height: 18px;
            color: #8e8e8e;
            transition: transform 0.3s ease;
        }

        .toggle-checkbox:checked+.close .close-icon {
            transform: rotate(180deg);
        }

        .content-body {
            padding: 0 15px 10px;
            transition: opacity 0.3s ease;
        }




        /*. inicio card desplegable */


        /* From Uiverse.io by Na3ar-17 */
        .cardDesplegable {

            border-radius: 20px;
            padding-bottom: 10px;
            position: relative;
            transition: max-height 0.3s ease, padding 0.3s ease;
            max-height: 400px;
            overflow: hidden;
            margin-bottom: 10px;
            background: #1e1e2f;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 215, 0, 0.1);

            &:has(.header .close .toggle-checkbox:checked) {
                max-height: 66px;
                padding: 0;

                .header {
                    .close {
                        opacity: 20;

                        .close-icon {

                            transform: rotate(180deg);
                        }
                    }
                }
            }

            &:has(.header .close .toggle-checkbox:not(:checked)) {

                .content {
                    .header {
                        animation: fadeSlideIn 0.35s ease-out forwards;
                        animation-delay: 0.05s;



                        .close {
                            opacity: 20;

                            .close-icon {
                                width: 20px;
                                aspect-ratio: 1;
                                color: #8e8e8e;
                                transform: rotate(90deg);
                            }
                        }
                    }
                }
            }



            &>.header {

                .content {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding: 10px 15px;

                    .wallet {
                        display: flex;
                        align-items: center;
                        gap: 6px;

                        .icon-wrapper {
                            padding: 10px;
                            border-radius: 15px;
                            background-color: #f0f0f0;
                            display: grid;
                            place-items: center;
                        }
                    }

                    .text {

                        .title,
                        .balance {
                            margin: 2px 0;
                        }

                        .title {
                            font-weight: semi-bold;
                            color: #8e8e8e;
                        }

                        .balance {
                            font-size: 20px;
                            font-weight: bold;
                        }
                    }

                    .close {
                        border: 2px solid #979595;
                        border-radius: 50%;
                        width: 30px;
                        height: 30px;
                        display: grid;
                        place-items: center;
                        cursor: pointer;
                        transition: opacity 0.3s ease;

                        .toggle-checkbox {
                            pointer-events: none;
                            width: 100%;
                            height: 100%;
                            display: none;
                            z-index: 100;
                        }

                        .close-icon {
                            width: 20px;
                            aspect-ratio: 1;
                            color: #8e8e8e;

                        }

                        &:hover {
                            background-color: #ffd700;


                        }
                    }
                }
            }

            .content {
                padding: 15px 15px 0px 15px;

                .header {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    opacity: 0;
                    padding: 10px 0px;

                    .title {
                        font-weight: bold;
                        font-size: 17px;
                    }


                }



            }


        }

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /*. fin card desplegable */


        #panelDetalles {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        #panelDetalles.activo {
            max-height: 500px;
        }


        #panelAjustes {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        #panelAjustes.activo {
            max-height: 500px;
        }

        /* ====================================================== */
        /* para efecto de texto del titulo */
        /* ====================================================== */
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

        #lista_clientes {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 250px;
            overflow-y: auto;
            margin: 4px 0 0 0;
            padding: 0;
            list-style: none;
            background: #2a2a3c;
            border: 2px solid #ffd700;
            border-radius: 12px;
            z-index: 9999;
            display: none;
            width: 100%;
            box-sizing: border-box;
        }

        .item-cliente {
            padding: 10px 12px;
            cursor: pointer;
            border-bottom: 1px solid #444;
            color: #fff;
            background: transparent;
        }

        .item-cliente:hover {
            background: #3a3a5c;
        }

        /* ====================================================== */
        /* === estilo para boton circular inicio=== */
        /* ====================================================== */

        :root {
            --hue: 223;
            --sat: 10%;
            --hue2: 150;
            /* ← Aproximado de #00ff88 */
            --sat2: 100%;
            --light2: 50%;
            --primary: #00ff88;
            /* ← Tu color directo */
            --trans-dur: 0.3s;
            --trans-timing: ease-in-out;
            --trans-timing2: cubic-bezier(0.42, -1.84, 0.42, 1.84);
            --trans-timing3: cubic-bezier(0.42, 0, 0.42, 1.84);
        }



        main {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
        }

        /* Light */
        .col {
            background-image: linear-gradient(hsl(var(--hue), var(--sat), 90%),
                    hsl(var(--hue), var(--sat), 75%));
            display: flex;
            flex: 1;
            padding: 0.3em 0;
            min-height: 1em;
        }

        .btn {
            background-color: transparent;
            background-image: linear-gradient(hsl(var(--hue), var(--sat), 80%),
                    hsl(var(--hue), var(--sat), 85%));
            border-radius: 50%;
            box-shadow:
                0 0 0 0.125em hsla(var(--hue2), var(--sat2), 50%, 0),
                0 0 0.25em hsl(var(--hue), var(--sat), 55%) inset,
                0 0.125em 0.125em hsl(var(--hue), var(--sat), 90%);
            cursor: pointer;
            margin: auto;
            outline: transparent;
            position: relative;
            width: 5em;
            height: 5em;
            transition: box-shadow var(--trans-dur) var(--trans-timing);
            -webkit-tap-highlight-color: transparent;
        }

        .btn:focus-visible {
            box-shadow:
                0 0 0 0.125em hsla(var(--hue2), var(--sat2), 50%, 1),
                0 0 0.25em hsl(var(--hue), var(--sat), 55%) inset,
                0 0.125em 0.125em hsl(var(--hue), var(--sat), 90%);
        }

        .btn:before,
        .btn:after {
            border-radius: inherit;
            content: "";
            display: block;
            position: absolute;
        }

        .btn:before {
            background-image: linear-gradient(hsl(var(--hue), var(--sat), 90%),
                    hsl(var(--hue), var(--sat), 80%));
            box-shadow: 0 0.75em 0.75em 0.25em hsla(var(--hue), 0%, 0%, 0.3);
            top: 0.55em;
            left: 0.55em;
            width: 3.7em;
            height: 3.7em;
            transition:
                box-shadow var(--trans-dur) var(--trans-timing2),
                transform var(--trans-dur) var(--trans-timing2);
        }

        .btn:after {
            background-color: hsl(var(--hue), var(--sat), 75%);
            background-image: linear-gradient(hsla(var(--hue), var(--sat), 90%, 0),
                    hsl(var(--hue), var(--sat), 90%));
            box-shadow:
                0 0.0625em 0 hsl(var(--hue), var(--sat), 90%) inset,
                0 -0.0625em 0 hsl(var(--hue), var(--sat), 90%) inset,
                0 0 0 0 hsla(var(--hue2), var(--sat2), var(--light2), 0.1) inset;
            top: 1.15em;
            left: 1.15em;
            width: 2.5em;
            height: 2.5em;
            transition:
                background-color var(--trans-dur) var(--trans-timing),
                box-shadow var(--trans-dur) var(--trans-timing),
                transform var(--trans-dur) var(--trans-timing2);
        }

        .btn__icon {
            display: block;
            position: absolute;
            top: calc(50% - 0.95em);
            left: calc(50% - 0.95em);
            width: 1.5em;
            height: 1.5em;
            transition: filter var(--trans-dur) var(--trans-timing);
            z-index: 1;
        }

        .btn__icon g {
            stroke: hsl(var(--hue), var(--sat), 70%);
            transition: stroke var(--trans-dur) var(--trans-timing);
        }

        .btn__sr {
            overflow: hidden;
            position: absolute;
            width: 0.5px;
            height: 0.5px;
        }

        .btn[aria-pressed="true"]:before,
        .btn[aria-pressed="true"]:after,
        .btn[aria-pressed="true"] .btn__icon {
            transform: scale(0.98);
        }

        .btn[aria-pressed="true"]:before {
            box-shadow: 0 0.375em 0.375em 0 hsla(var(--hue), 0%, 0%, 0.3);
            transition-timing-function: var(--trans-timing3);
        }

        .btn[aria-pressed="true"]:after {
            background-color: hsl(var(--hue), var(--sat), 90%);
            box-shadow:
                0 0.0625em 0 hsla(var(--hue2), var(--sat2), var(--light2), 0.5) inset,
                0 -0.0625em 0 hsla(var(--hue2), var(--sat2), var(--light2), 0.5) inset,
                0 0 0.75em 0.25em hsla(var(--hue2), var(--sat2), var(--light2), 0.1) inset;
            transition-timing-function:
                var(--trans-timing),
                var(--trans-timing),
                var(--trans-timing3);
        }

        .btn[aria-pressed="true"] .btn__icon {
            filter: drop-shadow(0 0 0.25em var(--primary));
        }

        .btn[aria-pressed="true"] .btn__icon g {
            stroke: var(--primary);
        }

        /* Dark */
        .col--dark {
            background-image: linear-gradient(hsl(var(--hue), var(--sat), 20%),
                    hsl(var(--hue), var(--sat), 5%));
        }

        .col--dark .btn {
            background-image: linear-gradient(hsl(var(--hue), var(--sat), 10%),
                    hsl(var(--hue), var(--sat), 15%));
            box-shadow:
                0 0 0 0.125em hsla(var(--hue2), var(--sat2), 50%, 0),
                0 0 0.25em hsl(var(--hue), var(--sat), 5%) inset,
                0 0.125em 0.125em hsl(var(--hue), var(--sat), 25%);
        }

        .col--dark .btn:focus-visible {
            box-shadow:
                0 0 0 0.125em hsla(var(--hue2), var(--sat2), 50%, 1),
                0 0 0.25em hsl(var(--hue), var(--sat), 5%) inset,
                0 0.125em 0.125em hsl(var(--hue), var(--sat), 25%);
        }

        .col--dark .btn:before {
            background-image: linear-gradient(hsl(var(--hue), var(--sat), 20%),
                    hsl(var(--hue), var(--sat), 10%));
            box-shadow: 0 0.75em 0.75em 0.25em hsla(var(--hue), 0%, 0%, 0.7);
        }

        .col--dark .btn:after {
            background-color: hsl(var(--hue), var(--sat), 10%);
            background-image: linear-gradient(hsla(var(--hue), var(--sat), 20%, 0),
                    hsl(var(--hue), var(--sat), 20%));
            box-shadow:
                0 0.0625em 0 hsl(var(--hue), var(--sat), 25%) inset,
                0 -0.0625em 0 hsl(var(--hue), var(--sat), 25%) inset,
                0 0 0 0 hsla(var(--hue2), var(--sat2), var(--light2), 0.1) inset;
        }

        .col--dark .btn__icon g {
            stroke: hsl(var(--hue), var(--sat), 5%);
        }

        .col--dark .btn[aria-pressed="true"]:before {
            box-shadow: 0 0.375em 0.375em 0 hsla(var(--hue), 0%, 0%, 0.7);
        }

        .col--dark .btn[aria-pressed="true"]:after {
            background-color: #1a1a2e;
            /* Fondo oscuro interno */
            box-shadow:
                0 0.0625em 0 #00ff88 inset,
                0 -0.0625em 0 #00ff88 inset,
                0 0 0.100em 0.100em rgba(0, 255, 51, 0.644) inset;
        }

        .col--dark .btn[aria-pressed="true"] text {

            color: #00ff88;
        }

        .col--dark .btn_d[aria-pressed="true"]:after {
            background-color: #1a1a2e;
            /* Fondo oscuro interno */
            box-shadow:
                0 0.0625em 0 #ff3300 inset,
                0 -0.0625em 0 #ff3300 inset,
                0 0 0.100em 0.100em rgba(0, 255, 51, 0.644) inset;
        }

        .col--dark .btn_d[aria-pressed="true"] text {

            color: #ff3300;
        }

        @media (min-width: 768px) {
            main {
                flex-direction: row;
            }

        }

        /* En móvil: cada campo en su propia fila */
        @media (max-width: 480px) {
            main {
                flex-direction: row;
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






        /* ======================================================
    MODAL VISTA PREVIA
    ====================================================== */
        #modalVistaPrevia {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            justify-content: center;
            align-items: flex-start;
            padding: 20px 10px;
            overflow-y: auto;
        }

        .modal-contenido {
            background: #fff;
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
            margin: 0 auto;
        }

        .modal-cabecera {
            background: #f5f5f5;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 12px 12px 0 0;
            position: sticky;
            top: 0;
        }

        .modal-cabecera h3 {
            margin: 0;
            color: #333;
            font-size: 1rem;
        }

        .modal-botones {
            display: flex;
            gap: 8px;
        }

        .btn-cerrar-modal {
            padding: 8px 14px;
            background: #6c757d;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-imprimir-modal {
            padding: 8px 16px;
            background: #2563eb;
            color: #141414;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .modal-cuerpo {
            padding: 25px;
            color: #000;
            background: #fff;
        }

        .vista-previa-cliente {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 20px;
            padding-top: 15px;
            padding-bottom: 15px;
            border-top: 1.3px dashed;
            border-bottom: 1.3px dashed;
            border-image: repeating-linear-gradient(90deg,
                    #1b1b1b,
                    #1b1b1b 8px,
                    transparent 8px,
                    transparent 16px) 1;
        }

        .vista-previa-cliente h2 {
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 5px;
        }

        .vista-previa-fecha {
            font-size: 0.85rem;
            color: #888;
        }

        .vista-previa-fila {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #d9d8d8;
            font-size: 0.95rem;
        }

        .vista-previa-fila.total {
            border-top: 2px;
            font-size: 1.15rem;
            font-weight: bold;
            color: #2563eb;

            margin-top: 10px;
            margin-bottom: 20px;
            padding-top: 15px;
            padding-bottom: 15px;
            border-top: 1.3px solid;
            border-bottom: 1.3px solid;
            border-image: repeating-linear-gradient(90deg,
                    #1b1b1b,
                    #1b1b1b 8px,
                    transparent 8px,
                    transparent 16px) 1;
        }

        .vista-previa-fila.usd {
            color: #2563eb;
        }

        .vista-previa-pie {
            margin-top: 30px;
            text-align: center;
            font-size: 0.75rem;
            color: #888;
        }













        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container-blc {
            width: min(95%, 425px);
            margin: 0 auto;
        }

        .invoice-container-blc {
            position: relative;
            margin-bottom: 2em;
            height: 100%;
        }

        .invoice-slot {
            width: 100%;
            height: 120px;
            background-color: #5f5e5e;
            border: 2px solid #515050;
            border-radius: 1em;
            box-shadow: 0 0 1px 0 #000, 0 5px 15px 0 rgba(0, 0, 0, 0.45);
        }

        /* background-color: #2b2b2b;
            border: 2px solid #2c2c2c;. */
        .slot-hole {
            background-color: #000;
            border-radius: 100vmax;
            width: 90%;
            height: 25px;
            margin: 1em auto;
            border: 1px solid #1b1b1b;
            box-shadow: 0 0 1px 0 #000, 0 5px 15px 0 rgba(0, 0, 0, 0.45);
        }

        .invoice {
            position: absolute;
            width: 85%;
            top: 1.5em;
            left: 50%;
            transform: translateX(-50%);
            background-color: #fff;
            color: #6b7280;
            padding: 1em;
            border-radius: 0.5em;
            box-shadow: 0 5px 25px 0 rgba(0, 0, 0, 0.15);
        }

        .invoice::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 80px;
            left: 0;
            top: 0;
            background: linear-gradient(180deg,
                    rgba(0, 0, 0, 0.95) 0%,
                    rgba(0, 0, 0, 0.75) 10%,
                    rgba(0, 0, 0, 0.65) 25%,
                    rgba(0, 0, 0, 0.45) 40%,
                    rgba(0, 0, 0, 0.25) 60%,
                    transparent 100%);
        }


        .invoice .title::before,
        .invoice .title::after {
            content: "";
            position: absolute;
            height: 1.5px;
            width: 100%;
            left: 0;

        }

        .vista-previa-cliente .title::before,
        .vista-previa-cliente .title::after {
            content: "";
            position: absolute;
            height: 1.5px;
            width: 100%;
            left: 0;

        }

        .invoice .title::before {
            top: 0;
        }

        .invoice .title::after {
            bottom: 0;
        }

        .invoice .amount {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 1rem;
            margin-bottom: 0.5em;
        }

        .invoice .amount .value {
            font-weight: 700;
            color: #000;
        }

        .invoice hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 0.75em 0;
        }

        .invoice .payment-status {
            border: 1px solid #ddd;
            padding: 1em;
            border-radius: 15px;
            margin-top: 1em;
        }

        .invoice .payment-status .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-transform: uppercase;
            font-weight: 500;
            color: #000;
            font-size: 0.9rem;
            margin-bottom: 0.5em;
        }

        .payers-list {
            list-style-type: none;
            margin: 0.5em 0;
        }

        .payers-list li {
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .payers-list li p {
            flex-grow: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
            padding: 0.5em;
            color: #333;
        }

        .payers-list .payer-image-container {
            padding: 0.5em;
            border-right: 1px solid #eee;
        }

        .payers-list .payer-image-container img {
            width: 35px;
            border-radius: 50%;
        }

        .payers-list .pay-tag {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0.3em 0.5em;
            font-size: 0.8rem;
        }

        .fa-circle-check {
            color: #22c55e;
        }

        .fa-clock {
            color: #d97706;
        }

        .status-progress {
            position: relative;
            margin: 1.5em 0 0.5em 0;
            height: 6px;
            background-image: linear-gradient(90deg, #000 75%, #eee 75%);
            border-radius: 3px;
        }

        .checkpoint {
            position: absolute;
            background: #fff;
            border: 2px solid #ddd;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 5px 10px 0 rgba(0, 0, 0, 0.15);
        }

        .checkpoint .circle {
            display: inline-block;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background-color: #000;
        }

        .checkpoint:nth-child(1) {
            left: 0;
            top: 0;
            transform: translate(-5%, -40%);
        }

        .checkpoint:nth-child(2) {
            left: 25%;
            top: 0;
            transform: translate(-25%, -40%);
        }

        .checkpoint:nth-child(3) {
            left: 50%;
            top: 0;
            transform: translate(-50%, -40%);
        }

        .checkpoint:nth-child(4) {
            left: 75%;
            top: 0;
            transform: translate(-75%, -40%);
        }

        .checkpoint:nth-child(5) {
            right: 0;
            top: 0;
            transform: translate(5%, -40%);
        }

        .fa-stamp {
            color: #000;
        }

        .btn-group-blc {
            display: flex;
            align-items: center;
            gap: 0.75em;
            margin-top: 3.25em;
        }

        .btn-modal {
            flex-grow: 1;
            border-radius: 100vmax;
            padding: 0.5em 0;
            font-size: 0.85rem;
            box-shadow: 0 5px 10px 0 rgba(0, 0, 0, 0.15);
            cursor: pointer;
            border: none;
            font-weight: 500;
        }

        .reminder-btn {
            color: #fff;
            background-color: #111827;
        }

        .download-btn {
            border: 1px solid #eee;
            background-color: #fff;
        }


        /* ======================================================
    ESTILOS EXCLUSIVOS PARA IMPRESIÓN
    ====================================================== */
        @media print {

            @page {
                /*size: 80mm auto;
                margin: 0;*/

                size: 78mm 70mm !important;
                /* ✅ Tamaño ticket exacto: ancho x alto size: 78mm 130mm; */
                margin: 4mm;
            }


            @page :header {
                display: none !important;
                content: '' !important;
            }

            @page :footer {
                display: none !important;
                content: '' !important;
            }


            body * {
                visibility: hidden;
                background: none !important;
            }

            html,
            body {
                width: 72mm !important;
                /* Un poco menos que el papel */
                height: auto !important;
                margin: 0 auto !important;
            }

            /* 🔑 Oculta TODA la página principal */
            body>*:not(#modalFactura) {
                display: none !important;
                visibility: hidden !important;
            }

            body {
                background: none !important;
                background-image: none !important;
                /* height: auto !important;*/
                min-height: 0 !important;
                /*margin: 0 !important;*/
                padding: 0 !important;
                overflow: visible !important;
            }

            /* 🔑 El modal ya no es fijo, se ajusta al contenido */
            #modalFactura {
                position: static !important;
                display: block !important;
                height: auto !important;
                min-height: 0 !important;
                background: transparent !important;
                padding: 0 !important;
                margin: 0 !important;
                overflow: visible !important;
            }

            html,

            .invoice-slot,
            .slot-hole {
                background: transparent !important;
                background-color: transparent !important;

            }


            #modalFactura {
                background: transparent !important;
                background-color: transparent !important;
            }


            * {
                -webkit-print-color-adjust: economy !important;
                print-color-adjust: economy !important;
                background-image: none !important;
            }

            #contenidoVistaPrevia {
                width: 90mm !important;
                /* Contenido aún más pequeño */
                max-width: 90mm !important;
                margin: 0 auto !important;
                box-sizing: border-box !important;
            }

            .nav-bottom,
            .container,
            .cabecera {}

            #modalFactura,
            #modalFactura * {

                visibility: visible;
            }

            #modalFactura {

                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                z-index: 10000;
                padding: 0;
            }

            .invoice-slot,
            .slot-hole,
            .btn-group-blc,
            .btn-modal,
            .btn-cerrar-modal2,
            .btn-imprimir-modal2 {

                display: none !important;
            }

            .invoice::before {
                content: "";
                position: absolute;
                width: 100%;
                height: 80px;
                left: 0;
                top: 0;
                background: none !important;
            }

            .vista-previa-cliente h2 {

                font-size: 1.2rem;
                color: #333 !important;
                margin-bottom: 5px;
            }

            .vista-previa-fecha {

                font-size: 0.85rem;
                color: #888 !important;
            }

            .invoice-container-blc {

                box-shadow: none;
                margin: 0;
                border-radius: 0;
            }

            .vista-previa-fila.total {
                color: #303031 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .invoice {

                padding: 0;
                box-shadow: none;
            }

            /* 💻 Por defecto: línea discontinua simple */
            .vista-previa-cliente {
                border-top: 1.3px dashed #333 !important;
                border-bottom: 1.3px dashed #333 !important;
                padding-top: 15px !important;
                padding-bottom: 15px !important;
            }

            * {
                -webkit-print-color-adjust: economy !important;
                print-color-adjust: economy !important;
                background-image: none !important;
            }



        }


        ```
        /* ======================================================
   📱 SOLO IMPRESIÓN EN TAMAÑO PEQUEÑO (ticket/A7)
   ====================================================== */
        @media print and (max-width: 85mm) {
            .vista-previa-cliente {
                border-top: none !important;
                border-bottom: none !important;
                border-image: none !important;
                padding-top: 10px !important;
                padding-bottom: 10px !important;
                background:
                    linear-gradient(90deg, #333 0 6px, transparent 6px 12px),
                    linear-gradient(90deg, #333 0 6px, transparent 6px 12px) !important;
                background-size: 12px 2px !important;
                background-repeat: repeat-x !important;
                background-position: top center, bottom center !important;
            }
        }

        ```
        /* ======================================================
   📱 SOLO IMPRESIÓN EN CELULAR — Regla SEPARADA
   ======================================================
@media print and (max-width: 768px) {
    .vista-previa-cliente {
        border-top: none !important;
        border-bottom: none !important;
        border-image: none !important;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
        background:
            linear-gradient(90deg, #333 0 6px, transparent 6px 12px),
            linear-gradient(90deg, #333 0 6px, transparent 6px 12px) !important;
        background-size: 12px 2px !important;
        background-repeat: repeat-x !important;
        background-position: top center, bottom center !important;
    }
}*/

        /* ==========================================
   📱 SOLO al IMPRIMIR en celular
   ==========================================
        @media print and (max-width: 768px) {
            .vista-previa-cliente {
                border-top: none !important;
                border-bottom: none !important;
                border-image: none !important;
                padding-top: 10px !important;
                padding-bottom: 10px !important;
                background:
                    linear-gradient(90deg, #333 0 6px, transparent 6px 12px),
                    linear-gradient(90deg, #333 0 6px, transparent 6px 12px) !important;
                background-size: 12px 2px !important;
                background-repeat: repeat-x !important;
                background-position: top center, bottom center !important;
            }
        }
*/
    </style>
</head>

<body>

    {{-- CABECERA FIJA  Barra de Navegación con Usuario --}}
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
                        <h1>{{ Auth::user()->name }} </h1>
                        <div class="fecha-hora" id="fechaHora"></div>
                    </div>
                </div>
            </div>
        </section>

        @can('ver compras')
            <!-- ✅ Formulario de Guardar Compra -->
            <form id="form-guardar-compra" action="{{ route('compras.guardar') }}" method="POST">
                @csrf

                <input type="hidden" id="cliente_select" name="cliente_id" required>
                <input type="hidden" id="valor_boton" name="valor_boton">
                @can('crear compras')
                    <button type="submit" id="btn-guardar-compra" class="btn-imprimir"
                        style="display: none; margin-bottom: 15px;">
                        💾 Registrar Compra
                    </button>
                @endcan
            </form>

            <div class="cliente-card">
                <div class="input-group">
                    <label>Cliente </label>
                    <div style="position: relative;">

                        <input type="text" id="buscar_cliente" placeholder="🔍 Escribe para buscar cliente..."
                            oninput="filtrarClientes(this.value)" autocomplete="off"
                            style="width: 100%; padding: 10px 12px; background: #2a2a3c; border: 2px solid #ffd700; border-radius: 12px; color: #fff; font-size: 0.9rem; outline: none;">


                        <ul id="lista_clientes"
                            style="position: absolute; top: 100%; left: 0; right: 0; max-height: 250px; overflow-y: auto; margin: 4px 0 0 0; padding: 0; list-style: none; background: #2a2a3c; border: 2px solid #ffd700; border-radius: 12px; z-index: 9999; display: none;">

                            @foreach ($clientes as $c)
                                <li class="item-cliente" data-id="{{ $c->id }}" data-nombre="{{ $c->nombres }}"
                                    onclick="seleccionarCliente(this)">
                                    {{ $c->nombres }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Tarjeta de Ajustes -->
            <div class="card">
                <div class="cardDesplegable">
                    <header class="header">
                        <div class="content">
                            <div class="wallet">
                                <div class="text">
                                    <h2 class="card-title">⚙️ Mostrar onza</h2>
                                </div>
                            </div>
                            <label class="close">
                                <input type="checkbox" id="card-toggle" class="toggle-checkbox" checked="" />
                                <svg class="close-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="currentColor" class="size-6">
                                    <path fill-rule="evenodd"
                                        d="M11.47 7.72a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 1 1-1.06 1.06L12 9.31l-6.97 6.97a.75.75 0 0 1-1.06-1.06l7.5-7.5Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </label>
                        </div>
                    </header>

                    <div class="content">
                        <div class="input-group">
                            <label>Onza</label>
                            <input type="number" name="onza" id="campo_onza" placeholder="Ej: 4000"
                                value="{{ $ultimo->onza ?? '' }}" step="0.01" oninput="calcularTodo()">
                        </div>
                        <div class="input-group">
                            <label>Tipo de cambio</label>
                            <input type="number" name="dolar" id="campo_dolar" placeholder="Ej: 3.35"
                                value="{{ $ultimo->dolar ?? '' }}" step="0.01" oninput="calcularTodo()">
                        </div>
                        <div class="input-group">
                            <label>Desc. %</label>
                            <input type="number" name="descuento" id="campo_descuento" placeholder="Ej: 10"
                                value="{{ $ultimo->descuento ?? '' }}" step="0.01" oninput="calcularTodo()">
                        </div>
                        <div id="estado_guardado" style="color: #facc15; margin-top: 10px; display: none;">
                            ✅ Autoguardado
                        </div>
                    </div>
                </div>
                <div class="row-two">
                    <div class="input-group">
                        <label>Ley</label>
                        <input type="number" id="ley" placeholder="Ej: 0.70 o 70" value="0.70" step="0.0001"
                            oninput="calcularTodo()">
                    </div>
                    <div class="input-group">
                        <label>Peso (g)</label>
                        <input type="number" id="peso" placeholder="Ej: 1 o 100" value="1" step="0.01"
                            oninput="calcularTodo()">
                    </div>
                </div>

                <div class="toggle-group">
                    <label>Truncar decimales</label>
                    <div class="toggle active" id="truncado" onclick="this.classList.toggle('active'); calcularTodo();">
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Resultados en Tiempo Real -->
            <div class="result-card">
                <h2 class="result-title">📋 Resultado calculado</h2>

                <div class="fila">
                    <span>Precio por gramo:</span>
                    <span class="destacado" id="precio_gramo">S/. 0.00</span>
                </div>

                <div class="fila">
                    <span>Gramos:</span>
                    <span id="gramos">0.00 g</span>
                </div>

                <div class="fila total">
                    <strong>Total:</strong>
                    <strong id="total">S/. 0.00</strong>
                </div>

                <div class="fila usd"
                    style="margin-top: 15px; border-top: 1px dashed rgba(138,180,248,0.3); padding-top: 15px;">
                    <span>Precio por gramo USD:</span>
                    <span id="precio_gramo_usd">$. 0.00</span>
                </div>

                <div class="fila usd">
                    <span>Total USD:</span>
                    <span id="total_usd">$. 0.00</span>
                </div>

                {{-- <button class="btn-imprimir" onclick="window.print()">🖨️ Imprimir Resultado</button> --}}
                <button type="button" id="btnAbrirFactura" class="btn-imprimir" onclick="abrirVistaPrevia()">🖨️
                    Imprimir Resultado</button>
            </div>
        @endcan
        <main class="main">
            <div class="col col--dark">
                <button id="btn0" class="btn" type="button" aria-pressed="false" data-valor-activo="0.0"
                    data-valor-inactivo="0" style="border-width: 0px;">
                    <svg class="btn__icon" aria-hidden="true">
                        <text x="11" y="12" font-family="Arial, sans-serif" font-size="17" font-weight="300"
                            text-anchor="middle" dominant-baseline="middle" fill="currentColor" color="#ccc">
                            A
                        </text>
                    </svg>
                    0
                </button>
            </div>
            <div class="col col--dark">
                <button id="btn1" class="btn" type="button" aria-pressed="false" data-valor-activo="0.05"
                    data-valor-inactivo="0" style="border-width: 0px;">
                    <svg class="btn__icon" aria-hidden="true">
                        <text x="11" y="12" font-family="Arial, sans-serif" font-size="17" font-weight="300"
                            text-anchor="middle" dominant-baseline="middle" fill="currentColor" color="#ccc">
                            B
                        </text>
                    </svg>
                    1
                </button>
            </div>

            <div class="col col--dark">
                <button id="btn2" class="btn" type="button" aria-pressed="false" data-valor-activo="0.10"
                    data-valor-inactivo="0" style="border-width: 0px;">
                    <svg class="btn__icon" aria-hidden="true">
                        <text x="11" y="12" font-family="Arial, sans-serif" font-size="17" font-weight="300"
                            text-anchor="middle" dominant-baseline="middle" fill="currentColor" color="#ccc">
                            C
                        </text>
                    </svg>
                    2
                </button>
            </div>
            <div class="col col--dark">
                <button id="btn3" class="btn" type="button" aria-pressed="false" data-valor-activo="0.15"
                    data-valor-inactivo="0" style="border-width: 0px;">
                    <svg class="btn__icon" aria-hidden="true">
                        <text x="11" y="12" font-family="Arial, sans-serif" font-size="17" font-weight="300"
                            text-anchor="middle" dominant-baseline="middle" fill="currentColor" color="#ccc">
                            D
                        </text>
                    </svg>
                    3
                </button>
            </div>
        </main>


        <div class="copy-right"><span>© Bashio Luke | Gracias por su preferencia</span></div>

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






    <!-- ==============================================
     MODAL: FACTURA
     ============================================== -->
    <div id="modalFactura"
        style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.75); justify-content: center; align-items: flex-start; padding: 20px 10px; overflow-y: auto;">
        <!-- Contenido de la factura -->
        <div class="container-blc" style="background: transparent; margin: 0 auto; max-width: 425px; width: 95%;">
            <section class="invoice-container-blc">
                <div class="invoice-slot">
                    <div class="slot-hole"></div>
                </div>
                <div class="invoice" id="contenidoVistaPrevia">
                    <!-- Aquí se inyecta el contenido JS-->
                </div>
            </section>
        </div>
    </div>
    <script>
        /*------------------------------------------------------------------*/
        // 📅 Fecha y Hora
        /*------------------------------------------------------------------*/
        function mostrarFechaHora() {
            const ahora = new Date();
            const dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
            const meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

            const diaSemana = dias[ahora.getDay()];
            const dia = ahora.getDate();
            const mes = meses[ahora.getMonth()];
            const anio = ahora.getFullYear();

            let horas = ahora.getHours();
            const minutos = String(ahora.getMinutes()).padStart(2, '0');
            const segundos = String(ahora.getSeconds()).padStart(2, '0');
            const ampm = horas >= 12 ? 'p.m.' : 'a.m.';

            horas = horas % 12;
            horas = horas ? horas : 12;

            document.getElementById('fechaHora').textContent =
                `${diaSemana} ${dia} ${mes} ${anio}, ${horas}:${minutos}:${segundos} ${ampm}`;
        }

        /*------------------------------------------------------------------*/
        // 🔘 Obtener valor del botón activo
        /*------------------------------------------------------------------*/
        function obtenerValorActivo() {
            const btn0 = document.getElementById("btn0");
            const btn1 = document.getElementById("btn1");
            const btn2 = document.getElementById("btn2");
            const btn3 = document.getElementById("btn3");

            if (btn0 && btn0.getAttribute("aria-pressed") === "true") {
                return parseFloat(btn0.dataset.valorActivo) || 0; // ✅ btn0 → valor de btn0
            }
            if (btn1 && btn1.getAttribute("aria-pressed") === "true") {
                return parseFloat(btn1.dataset.valorActivo) || 0;
            }
            if (btn2 && btn2.getAttribute("aria-pressed") === "true") {
                return parseFloat(btn2.dataset.valorActivo) || 0;
            }
            if (btn3 && btn3.getAttribute("aria-pressed") === "true") {
                return parseFloat(btn3.dataset.valorActivo) || 0;
            }
            return 0;
        }

        /*------------------------------------------------------------------*/
        // 🔘 Clase para controlar botones excluyentes
        /*------------------------------------------------------------------*/
        class OnOffButton {
            constructor(este, losOtros = []) {
                this.este = este;
                this.losOtros = losOtros;
                this.este.addEventListener("click", () => this.alPulsar());
            }

            alPulsar() {
                const yaActivo = this.este.getAttribute("aria-pressed") === "true";
                if (yaActivo) return; // Mantener activo

                // Activar este
                this.este.setAttribute("aria-pressed", "true");

                // Desactivar los demás
                this.losOtros.forEach(boton => {
                    boton.setAttribute("aria-pressed", "false");
                });

                // Recalcular al cambiar
                calcularTodo();
            }
        }

        /*------------------------------------------------------------------*/
        // 📐 Función de cálculo principal
        /*------------------------------------------------------------------*/
        function calcularTodo() {
            const valorBoton = obtenerValorActivo();

            let onza = parseFloat(document.getElementById('campo_onza')?.value) || 0;
            let tipoCambio = parseFloat(document.getElementById('campo_dolar')?.value) || 0;
            let descuento = parseFloat(document.getElementById('campo_descuento')?.value) || 0;
            let ley = parseFloat(document.getElementById('ley')?.value) || 0;
            let peso = parseFloat(document.getElementById('peso')?.value) || 0;
            const truncado = document.getElementById('truncado')?.classList.contains('active');

            if (ley >= 1) ley /= 100;

            const gramosPorOnza = 31.1035;
            let precioGramoUSD = onza / gramosPorOnza;
            let precioGramo = precioGramoUSD * tipoCambio;
            let precioGramoLey = precioGramo * ley;
            let montoDescuento = precioGramoLey * (descuento / 100);
            let precioFinalGramo = precioGramoLey - montoDescuento;

            let valosJ = valorBoton * precioFinalGramo;
            // ✅ Sumar valor del botón
            precioFinalGramo = precioFinalGramo + valosJ;


            if (truncado) {
                precioFinalGramo = truncar(precioFinalGramo);
            }

            let total = precioFinalGramo * peso;
            let gramoUSD = tipoCambio ? precioFinalGramo / tipoCambio : 0;
            let totalUSD = gramoUSD * peso;

            // Mostrar resultados
            const elPrecioGramo = document.getElementById('precio_gramo');
            const elGramos = document.getElementById('gramos');
            const elTotal = document.getElementById('total');
            const elPrecioUSD = document.getElementById('precio_gramo_usd');
            const elTotalUSD = document.getElementById('total_usd');

            if (elPrecioGramo) elPrecioGramo.textContent = `S/. ${precioFinalGramo.toFixed(2)}`;
            if (elGramos) elGramos.textContent = `${peso.toFixed(2)} g`;
            if (elTotal) elTotal.textContent = `S/. ${total.toFixed(2)}`;
            if (elPrecioUSD) elPrecioUSD.textContent = `$. ${gramoUSD.toFixed(2)}`;
            if (elTotalUSD) elTotalUSD.textContent = `$. ${totalUSD.toFixed(2)}`;
        }

        /*------------------------------------------------------------------*/
        // 🔢 Truncar decimales
        /*------------------------------------------------------------------*/
        const truncar = (num, decimales = 0) => {
            const f = 10 ** decimales;
            return Math.trunc(num * f) / f;
        };

        /*------------------------------------------------------------------*/
        // ⚙️ Cambiar texto del acordeón
        /*------------------------------------------------------------------*/
        function actualizarTexto() {
            const checkbox = document.getElementById('card-toggle');
            const titulo = document.querySelector('.card-title');
            if (!checkbox || !titulo) return;

            titulo.textContent = checkbox.checked ? '⚙️ Mostrar ajustes' : '⚙️ Ocultar ajustes';
        }

        /*------------------------------------------------------------------*/
        // 💾 Guardar cambios automaticamente
        /*------------------------------------------------------------------*/
        let temporizador;

        function guardarCambios() {
            const onza = document.getElementById('campo_onza')?.value;
            const dolar = document.getElementById('campo_dolar')?.value;
            const descuento = document.getElementById('campo_descuento')?.value;

            if (!onza || !dolar || !descuento) return;

            const estado = document.getElementById('estado_guardado');
            if (estado) estado.style.display = 'block';

            fetch('{{ route('calculadora.guardar') }}', {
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
                    if (estado) setTimeout(() => estado.style.display = 'none', 1500);
                })
                .catch(err => {
                    console.error('Error:', err);
                    if (estado) {
                        estado.textContent = '⚠️ Error al guardar';
                        estado.style.color = '#ef4444';
                    }
                });
        }

        /*------------------------------------------------------------------*/
        // 🔍 Búsqueda de clientes
        /*------------------------------------------------------------------*/
        function filtrarClientes(texto) {
            const lista = document.getElementById('lista_clientes');
            if (!lista) return;

            const items = lista.querySelectorAll('.item-cliente');
            let hayCoincidencias = false;

            texto = texto.toLowerCase().trim();

            items.forEach(item => {
                const nombre = item.dataset.nombre?.toLowerCase() || '';
                const mostrar = nombre.includes(texto) || texto === '';

                item.style.display = mostrar ? 'block' : 'none';

                if (mostrar) {
                    hayCoincidencias = true;
                }
            });

            lista.style.display = 'block';

            // Solo mostramos mensaje si no hay coincidencias
            if (!hayCoincidencias && texto !== '') {
                lista.innerHTML = `
            <li class="sin-resultados">
                No se encontraron clientes
            </li>
            `;
            }

            // Si el usuario borra todo, restauramos la lista completa
            if (texto === '') {
                restaurarLista();
            }
        }

        function restaurarLista() {
            const lista = document.getElementById('lista_clientes');
            if (!lista) return;

            const clientes = @json($clientes);
            lista.innerHTML = '';
            clientes.forEach(c => {
                const li = document.createElement('li');
                li.className = 'item-cliente';
                Object.assign(li.dataset, {
                    id: c.id,
                    nombre: c.nombres
                });
                li.textContent = c.nombres;
                Object.assign(li.style, {
                    padding: '10px 12px',
                    cursor: 'pointer',
                    borderBottom: '1px solid #444'
                });
                li.onmouseover = () => li.style.background = '#3a3a5c';
                li.onmouseout = () => li.style.background = 'transparent';
                li.onclick = () => seleccionarCliente(li);
                lista.appendChild(li);
            });
        }

        function seleccionarCliente(elemento) {
            const nombre = elemento.dataset.nombre;
            document.getElementById('buscar_cliente').value = nombre;
            document.getElementById('cliente_select').value = elemento.dataset.id;
            document.getElementById('lista_clientes').style.display = 'none';
        }

        /*------------------------------------------------------------------*/
        // 🚀 INICIALIZACIÓN GENERAL
        /*------------------------------------------------------------------*/
        document.addEventListener('DOMContentLoaded', () => {
            const btn0 = document.getElementById('btn0');
            const btn1 = document.getElementById('btn1');
            const btn2 = document.getElementById('btn2');
            const btn3 = document.getElementById('btn3');

            // ✅ Inicializar botones circulares
            if (btn0 && btn1 && btn2 && btn3) {
                new OnOffButton(btn0, [btn1, btn2, btn3]);
                new OnOffButton(btn1, [btn0, btn2, btn3]);
                new OnOffButton(btn2, [btn0, btn1, btn3]);
                new OnOffButton(btn3, [btn0, btn1, btn2]);

                btn0.setAttribute('aria-pressed', 'true');
                calcularTodo();
            }

            // ✅ Eventos de campos
            ['campo_onza', 'campo_dolar', 'campo_descuento', 'ley', 'peso'].forEach(id => {
                document.getElementById(id)?.addEventListener('input', () => {
                    clearTimeout(temporizador);
                    temporizador = setTimeout(guardarCambios, 600);
                    calcularTodo();
                });
            });

            // ✅ Buscador de clientes
            document.getElementById('buscar_cliente')?.addEventListener('focus', () => {
                document.getElementById('lista_clientes').style.display = 'block';
            });

            document.addEventListener('click', e => {
                const buscador = document.getElementById('buscar_cliente');
                const lista = document.getElementById('lista_clientes');
                if (buscador && lista && !buscador.contains(e.target) && !lista.contains(e.target)) {
                    lista.style.display = 'none';
                }
            });

            // ✅ Checkbox del acordeón
            document.getElementById('card-toggle')?.addEventListener('change', actualizarTexto);



            // ✅ Iniciar todo
            mostrarFechaHora();
            calcularTodo();
            actualizarTexto();
            inicializarSubmenu();
            setInterval(mostrarFechaHora, 60000);
        });
        /*------------------------------------------------------------------*/
        // 🔹 6. SUBMENÚ DE COMPRAS
        /*------------------------------------------------------------------*/
        function inicializarSubmenu() {
            // ✅ Submenú de análisis
            const enlaceAnalisis = document.getElementById('menuAnalisis');
            const submenuAnalisis = document.getElementById('submenuAnalisis');
            const enlaceCompras = document.getElementById('menuCompras');
            const submenuCompras = document.getElementById('submenuCompras');
            enlaceAnalisis?.addEventListener('click', e => {
                e.preventDefault();
                submenuAnalisis?.classList.toggle('mostrar');
            });
            document.addEventListener('click', e => {
                if (enlaceAnalisis && submenuAnalisis &&
                    !enlaceAnalisis.contains(e.target) && !submenuAnalisis.contains(e.target)) {
                    submenuAnalisis.classList.remove('mostrar');
                }
            });
            enlaceCompras?.addEventListener('click', e => {
                e.preventDefault();
                submenuCompras?.classList.toggle('mostrar');
            });
            document.addEventListener('click', e => {
                if (enlaceCompras && submenuCompras &&
                    !enlaceCompras.contains(e.target) && !submenuCompras.contains(e.target)) {
                    submenuCompras.classList.remove('mostrar');
                }
            });
        }
        /*------------------------------------------------------------------*/
        // 💾 Guardar Compra en Base de Datos - CORREGIDO
        /*------------------------------------------------------------------*/

        document.addEventListener('DOMContentLoaded', () => {
            const formCompra = document.getElementById('form-guardar-compra');
            const btnGuardar = document.getElementById('btn-guardar-compra');
            const clienteSelect = document.getElementById('cliente_select');
            const precioGramoElement = document.getElementById('precio_gramo');

            // ✅ Función para extraer el valor NUMÉRICO del span
            function obtenerPrecioGramoActual() {
                const texto = precioGramoElement?.textContent || '';
                console.log('🔍 Texto completo del span:', texto);

                // Mejor expresión: captura TODO el número incluyendo decimales
                const coincidencia = texto.match(/\d+(?:[.,]\d+)*\.?\d*/);
                if (!coincidencia) return 0;

                // Limpiar comas de miles y convertir
                const numeroLimpio = coincidencia[0].replace(/,/g, '');
                const valor = parseFloat(numeroLimpio);

                console.log('✅ Valor extraído:', valor);
                return valor;
            }

            // ✅ Mostrar botón cuando se selecciona cliente
            const verificarCliente = setInterval(() => {
                if (clienteSelect && clienteSelect.value && clienteSelect.value !== '') {
                    if (btnGuardar) btnGuardar.style.display = 'block';
                    clearInterval(verificarCliente);
                }
            }, 300);

            // ✅ Manejar envío
            formCompra?.addEventListener('submit', async (e) => {
                e.preventDefault(); // Evitar recarga 

                const clienteId = clienteSelect?.value;
                console.log('✅ cliente_id:', clienteId);

                if (!clienteId) {
                    alert('⚠️ Selecciona un cliente primero');
                    return;
                }

                // 🔑 LEER EL VALOR EN EL MOMENTO DE ENVIAR, NO AL CARGAR
                const precioGramoValor = obtenerPrecioGramoActual();

                // Recopilar datos
                const datos = {
                    cliente_id: clienteId,
                    onza: parseFloat(document.getElementById('campo_onza')?.value) || 0,
                    dolar: parseFloat(document.getElementById('campo_dolar')?.value) || 0,
                    descuento: parseFloat(document.getElementById('campo_descuento')?.value) || 0,
                    ley: parseFloat(document.getElementById('ley')?.value) || 0,
                    peso: parseFloat(document.getElementById('peso')?.value) || 0,
                    precioGramo: precioGramoValor, // ✅ Valor actualizado
                    valor_boton: obtenerValorActivo(),
                    obs: '',
                };

                console.log('📤 Datos a enviar:', datos);

                try {
                    const res = await fetch('{{ route('compras.guardar') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(datos)
                    });

                    const textoRespuesta = await res.text();
                    console.log('📥 Respuesta del servidor:', textoRespuesta);

                    let json;
                    try {
                        json = JSON.parse(textoRespuesta);
                    } catch (e) {
                        alert('⚠️ El servidor no devolvió JSON válido');
                        return;
                    }

                    if (json.success) {
                        alert(`✅ ${json.mensaje}\nTotal: S/. ${json.total || '0.00'}`);
                    } else {
                        alert('❌ Error: ' + (json.mensaje || 'Desconocido'));
                    }
                } catch (err) {
                    console.error('❌ Error completo:', err);
                    alert('❌ Revisa F12 → Consola para ver detalles');
                }
            });
        });


        /*------------------------------------------------------------------*/
        // Vista Previa impresion 
        /*------------------------------------------------------------------*/


        // ✅ Abrir vista previa y llenar el modal
        function abrirVistaPrevia() {
            const clienteInput = document.getElementById('buscar_cliente');
            const pesoCSpan = document.getElementById('gramos');
            const precioGramoSpan = document.getElementById('precio_gramo');
            const totalElement = document.getElementById('total');

            // 📌 Cliente
            const cliente = clienteInput && clienteInput.value ? clienteInput.value.trim() : 'Cliente ocasional';

            // 📌 Peso Comprado
            let pesoComprado = '0.00';
            if (pesoCSpan) {
                const texto = pesoCSpan.textContent;
                const coincidencia = texto.match(/(\d+\.\d+)/);
                if (coincidencia) {
                    pesoComprado = coincidencia[1];
                }
            }

            // 📌 Precio por Gramo
            let precioGramoValor = '0.00';
            if (precioGramoSpan) {
                const texto = precioGramoSpan.textContent;
                const coincidencia = texto.match(/(\d+\.\d+)/);
                if (coincidencia) {
                    precioGramoValor = coincidencia[1];
                }
            }

            // 📌 Total
            const totalTexto = totalElement && totalElement.textContent ? totalElement.textContent : 'S/. 0.00';

            // 📅 Fecha corta + Hora
            const fecha = new Date().toLocaleString('es-PE', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });

            // ✏️ Contenido del modal
            const contenido = document.getElementById('contenidoVistaPrevia');
            if (contenido) {
                contenido.innerHTML = `
            <div class="vista-previa-cliente ">
                <h2 class="title">${cliente}</h2>
                <div class="vista-previa-fecha">${fecha}</div>
            </div>

            <div class="vista-previa-fila">
                <span>Peso en gramos:</span>
                <span>${pesoComprado} g</span>
            </div>

            <div class="vista-previa-fila">
                <span>Precio por gramo:</span>
                <span>S/. ${precioGramoValor}</span>
            </div>
            <div class="vista-previa-fila total" stely="color: #303031;">
                <span>TOTAL A PAGAR:</span>
                <span>${totalTexto}</span>
            </div>

            <div class="vista-previa-pie">
                <p>¡Gracias por su preferencia!</p>
                <p>BUY BLC</p>
            </div>
            <div class="btn-group-blc">
                <button type="button" class="btn-modal reminder-btn btn-cerrar-modal" id="btnCerrarFactura" onclick="cerrarModalFactura()">Cerrar</button>
                <button type="button" class="btn-modal download-btn btn-imprimir-modal" onclick="imprimirComprobante()">Imprimir</button>
            </div>
            
        `;
            }

            // 🪟 MOSTRAR MODAL AHORA MISMO
            const modal = document.getElementById('modalFactura');
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }

            // ✅ Asignar evento al botón Cerrar recién creado
            setTimeout(() => {
                const btnCerrar = document.getElementById('btnCerrarFactura');
                if (btnCerrar) {
                    btnCerrar.addEventListener('click', cerrarModalFactura);
                }
            }, 0);
        }

        // ✅ Imprimir comprobante/*
        //function imprimirComprobante() {
        //    window.print();
        //}
        async function imprimirComprobante() {
            const clienteInput = document.getElementById('buscar_cliente');
            const pesoSpan = document.getElementById('gramos');
            const precioGramoSpan = document.getElementById('precio_gramo');
            const totalSpan = document.getElementById('total');

            // 📌 Recopilar datos
            const datos = {
                cliente: clienteInput?.value?.trim() || 'Cliente ocasional',
                fecha: new Date().toLocaleString('es-PE', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                }),
                peso: pesoSpan?.textContent || '0.00 g',
                precio_gramo: precioGramoSpan?.textContent || 'S/. 0.00',
                total: totalSpan?.textContent || 'S/. 0.00',
            };

            try {
                // 📤 Enviar al servidor
                const respuesta = await fetch('{{ route('comprobante.generar-pdf') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(datos)
                });

                if (!respuesta.ok) throw new Error('Error al generar PDF');

                // 📥 Abrir en pestaña nueva
                const blob = await respuesta.blob();
                const url = window.URL.createObjectURL(blob);

                // ✅ Abrir en pestaña nueva
                const ventana = window.open(url, '_blank');

                // 💡 Esperar a que cargue y sugerir imprimir
                setTimeout(() => {
                    if (ventana) {
                        ventana.print();
                        /*const confirmar = confirm('¿Abrir vista de impresión?\nPresiona Ctrl+P o Cmd+P cuando veas el comprobante.');
                        if (confirmar) {
                            ventana.print();
                        }*/
                    }
                }, 500);

                // Limpiar
                setTimeout(() => window.URL.revokeObjectURL(url), 10000);

            } catch (error) {
                console.error('❌ Error:', error);
                alert('❌ No se pudo generar el PDF. Intenta nuevamente.');
            }
        }

        function imprimirComprobante_descarga() {
            const modal = document.getElementById('modalFactura');
            const contenido = document.getElementById('contenidoVistaPrevia');
            const botones = contenido?.querySelector('.btn-group-blc');

            // Ocultar botones
            if (botones) botones.style.display = 'none';

            // Quitar fondo oscuro
            if (modal) modal.style.background = 'transparent';

            // ⏳ Pequeña espera para que se apliquen los estilos
            setTimeout(() => {
                window.print();

                // Restaurar después
                setTimeout(() => {
                    if (botones) botones.style.display = 'flex';
                    if (modal) modal.style.background = 'rgba(0,0,0,0.75)';
                }, 300);
            }, 100);
        }


        function imprimirComprobante2() {
            const modal = document.getElementById('modalFactura');
            const contenido = document.getElementById('contenidoVistaPrevia');
            const botones = contenido?.querySelector('.btn-group-blc');

            // 1. Ocultar botones temporalmente
            if (botones) botones.style.display = 'none';

            // 2. Quitar el fondo oscuro del modal para imprimir limpio. transparent
            if (modal) modal.style.background = 'transparent';

            // 3. Imprimir
            window.print();

            // 4. Restaurar todo después
            setTimeout(() => {
                if (botones) botones.style.display = 'flex';
                if (modal) modal.style.background = 'rgba(0,0,0,0.75)';
            }, 300);
        }

        // ✅ Cerrar modal
        function cerrarModalFactura() {
            const modal = document.getElementById('modalFactura');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        // ✅ Cerrar al hacer clic fuera del contenido
        const modal = document.getElementById('modalFactura');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) cerrarModalFactura();
            });
        }
    </script>

</body>

</html>

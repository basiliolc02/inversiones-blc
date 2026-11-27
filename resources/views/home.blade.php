@extends('layouts.app')

{{-- ✅ El 'use' va aquí, arriba, fuera de @section --}}
@php
    use Illuminate\Support\Facades\DB;
@endphp

@section('content')
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0B1F3A 0%, #1E3A8A 100%);
            color: #F8FAFC;
            min-height: 100vh;
        }

        .home-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .hero {
            text-align: center;
            margin-bottom: 50px;
        }

        .hero h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #FFFFFF;
        }

        .hero p {
            font-size: 18px;
            color: #94A3B8;
        }

        .highlight {
            color: #D4AF37;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .card {
            border-radius: 16px;
            border: 0px;
            padding: 30px;
            box-shadow: 0 10px 20px rgba(250, 250, 250, 0.319);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            margin-bottom: 30px;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(241, 241, 235, 0.963);
        }

        .card-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .card h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #1E3A8A;
        }

        .card p {
            color: #64748B;
            font-size: 15px;
        }

        .card-calucar {
            position: relative;
            overflow: hidden;

        }

        .card-calucar::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(71deg, rgba(13, 18, 18, 0.7), rgba(15, 28, 62, 0.659), rgba(13, 18, 18, 0.7)),
                url('{{ asset('images/fondo-calcular.png') }}') center/cover;
            opacity: 2;
            /* El gradiente ya controla la oscuridad */
            z-index: 0;
        }

        .card-blc {
            position: relative;
            z-index: 1;
            /* Por encima de la imagen */
            background: #ffffffd2;
            /* Color sólido */
            color: #fff;
            padding: 15px;
            border-radius: 8px;
        }

        /* También el texto directo dentro de div1 queda nítido */
        .card-calucar>*:not(.card-blc) {
            position: relative;
            z-index: 1;
        }

        .stats-section {
            margin-top: 60px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 25px;
            text-align: center;
        }

        .stat-box h3 {
            font-size: 32px;
            color: #D4AF37;
            margin-bottom: 8px;
        }

        .stat-box p {
            color: #94A3B8;
            font-size: 14px;
        }

        footer {
            margin-top: 60px;
            text-align: center;
            color: #94A3B8;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 28px;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }
        }






        /*.   tarjeta de administrador */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container-blc {
            width: min(95%, 425px);
            margin: 1em auto;
        }

        /* ---- invoice ---- */
        .invoice-container-blc {
            position: relative;
            margin-bottom: 2em;
            height: 100%;
            /* 630px;*/
        }

        .invoice-slot {
            width: 100%;
            height: 120px;
            background-color: #2b2b2b;
            border: 2px solid #2c2c2c;
            border-radius: 1em;
            box-shadow: 0 0 1px 0 #000, 0 5px 15px 0 rgba(0, 0, 0, 0.45);
        }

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

        .invoice .title {
            position: relative;
            font-size: 1.15rem;
            padding: 0.55em 0;
            letter-spacing: 0.5px;
            text-align: center;
            margin-bottom: 1.25em;
            font-weight: 500;
            color: #1b1b1b;
        }

        .invoice .title::before {
            content: "";
            position: absolute;
            height: 1.5px;
            width: 100%;
            top: 0;
            left: 0;
            background-image: repeating-linear-gradient(90deg,
                    #1b1b1b,
                    #1b1b1b 8px,
                    transparent 8px,
                    transparent 16px);
        }

        .invoice .title::after {
            content: "";
            position: absolute;
            height: 1.5px;
            width: 100%;
            bottom: 0;
            left: 0;
            background-image: repeating-linear-gradient(90deg,
                    #1b1b1b,
                    #1b1b1b 8px,
                    transparent 8px,
                    transparent 16px);
        }

        .invoice .amount,
        .invoice .payment-status .heading {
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

        .invoice .payment-status {
            border: 1px solid #ddd;
            padding: 1em;
            border-radius: 15px;
            margin-top: 1em;
        }

        .invoice .payment-status .heading span {
            text-transform: uppercase;
            font-weight: 500;
            color: #000;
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
        }

        .fa-circle-check {
            color: #22c55e;
        }

        .fa-clock {
            color: #d97706;
        }

        .btn-group-blc {
            display: flex;
            align-items: center;
            gap: 0.75em;
            margin-top: 1.25em;
        }

        .status-progress {
            position: relative;
            margin: 1.5em 0 0.5em 0;
            height: 6px;
            background-image: linear-gradient(90deg, #000 75%, #eee 75%);
        }

        .checkpoint {
            position: absolute;
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid red;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 0.5px solid #eee;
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

        .btn {
            flex-grow: 1;
            border-radius: 100vmax;
            padding: 0.5em 0;
            font-size: 0.85rem;
            box-shadow: 0 5px 10px 0 rgba(0, 0, 0, 0.15);
            cursor: pointer;
        }

        .reminder-btn {
            color: #fff;
            background-color: #111827;
            border: 1px solid #1b1b1b;
        }

        .download-btn {
            border: 1px solid #eee;
            background-color: #fff;
        }

        /* ----------- */

        hr {
            border: none;
            height: 1px;
            background-color: #ddd;
            margin: 0.75em 0;
        }

        /* payment info */

        .payment-info-blc {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 0.75em 1em;
            font-size: 1rem;
            color: #6b7280;
        }

        .card-info-blc {
            display: flex;
            align-items: center;
            gap: 0.75em;
        }

        .card-icon-blc {
            display: inline-block;
            width: 35px;
            height: 26px;
            background-color: #1a43bf;
            border-radius: 5px;
        }

        .pay-now-btn {
            font-size: 1.15rem;
            background-color: #111827;
            color: #fff;
            width: 100%;
            padding: 0.75em 0;
            border: 2px solid #1b1b1b;
            border-radius: 0.75em;
            box-shadow: 0 0 1px 0 #000, 0 5px 15px 0 rgba(0, 0, 0, 0.45);
            cursor: pointer;
        }

        @media (max-width: 424px) {
            h1 {
                font-size: 1.2rem;
            }

            .invoice {
                padding: 0.75em;
            }

            .invoice .title {
                position: relative;
                font-size: 1rem;
                padding: 0.5em 0;
            }

            .slot-hole {
                width: 95%;
            }

            .invoice {
                width: 90%;
            }

            .invoice .amount {
                font-size: 0.85rem;
            }

            .payers-list li p {
                font-size: 0.85rem;
            }

            .payers-list .pay-tag {
                font-size: 0.8rem;
            }

            .btn {
                padding: 0.5em 0;
                font-size: 0.8rem;
            }

            .payment-info {
                font-size: 0.95rem;
            }

            .pay-now-btn {
                font-size: 1.05rem;
            }
        }
    </style>
    <div class="home-container">


        <section class="container-blc">
  
        <!-- Hero Section -->
        <div class="hero">
            <h1>Bienvenido, <span class="highlight">{{ Auth::user()->name }}</span></h1>
            <p>Sistema de Gestión de Inversiones y Cálculos Financieros</p>
        </div>
        @role('administrador')
            <a href="{{ route('admin.usuarios.index') }}" class="card">
                <div class="card-icon">👥</div>
                <h3>Administración</h3>
                <p>Gestionar usuarios, roles y permisos del sistema.</p>
            </a>
        @endrole

        <!-- Accesos Directos -->
        <div class="cards-grid">

            @can('ver compras')
                <a href="{{ route('calculadora') }}" class="card card-calucar">

                    <div class="card-icon">🧮</div>
                    <div class="card-blc">
                        <h3>Compra Regular</h3>
                        <p>Realiza comprar regular de forma rápida y segura.</p>
                    </div>
                </a>
            @endcan

            @can('ver analisis')
                <a href="{{ route('compra_mayors.crear') }}" class="card card-compra">
                    <div class="card-icon">📊</div>
                    <h3>Compra Analizada</h3>
                    <p>Administra registros de compra analizada y valores de referencia.</p>
                </a>
            @endcan

            @role('administrador')
                <a href="{{ route('admin.usuarios.index') }}" class="card card-admin">
                    <div class="card-icon">👥</div>
                    <h3>Administración</h3>
                    <p>Gestiona usuarios, roles y permisos del sistema.</p>
                </a>
            @endrole

        </div>


        <!-- Footer -->
        <footer>
            © {{ date('Y') }} Sistema de Inversiones. Todos los derechos reservados.
        </footer>
    </div>
@endsection

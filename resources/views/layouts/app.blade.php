@section('content')
    <style>
        .container {
            max-width: 100%;
            padding: 0;
            margin: 0;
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

    </style>

    <!doctype html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Home') }}</title>

        <!-- Fonts -->
        <link rel="dns-prefetch" href="//fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
        <!--   -->

    </head>

    <body>
        <div id="app">
            @if (!request()->is('login') && !request()->is('register'))
                <nav class="navbar navbar-expand-md shadow-sm" >
                    <div class="container">
                        {{--
                        <a class="navbar-brand" href="{{ route('home') }}" style="color: #F8FAFC; font-weight: 600;">
                            {{ config('app.name', 'Home') }}
                        </a>
                        --}}

                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="{{ __('Toggle navigation') }}"
                            style="border-color: rgba(255,255,255,0.2);">
                            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <!-- Left Side Of Navbar -->
                            <ul class="navbar-nav me-auto">
                            </ul>

                            <!-- Right Side Of Navbar -->
                            <ul class="navbar-nav ms-auto">
                                <!-- Authentication Links -->
                                @guest
                                    @if (Route::has('login'))
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('login') }}" style="color: #E2E8F0;">
                                                {{ __('Login') }}
                                            </a>
                                        </li>
                                    @endif
                                    @if (Route::has('register'))
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('register') }}" style="color: #E2E8F0;">
                                                {{ __('Register') }}
                                            </a>
                                        </li>
                                    @endif
                                @else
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
                                    {{--
                                    <li class="nav-item dropdown">
                                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                            style="color: #F8FAFC;">
                                            {{ Auth::user()->name }}
                                        </a>

                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown"
                                            style="background-color: #1E293B; border: 1px solid rgba(255,255,255,0.1);">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('logout') }}"
                                                    onclick="event.preventDefault();
                                   document.getElementById('logout-form').submit();"
                                                    style="color: #E2E8F0;">
                                                    {{ __('Salir') }}
                                                </a>
                                            </li>
                                        </ul>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </li>--}}
                                @endguest
                            </ul>
                        </div>
                    </div>
                </nav>
            @endif
            <main class="py-0">{{-- py-4. blc --}}
                @yield('content')
            </main>
        </div>
    </body>

    </html>

@extends('layouts.app')

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #e0e5eb 0%, #c8d0da 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Lado izquierdo: imagen decorativa */
        .image-side {
            flex: 1.3;
            background: url('{{ asset('images/SoftLuque.png') }}') center/cover no-repeat;
            /*background: url('https://images.unsplash.com/photo-1593489850856-1a4e2d1b4b52?q=80&w=1000') center/cover no-repeat;*/
            position: relative;
            display: none;
        }

        /* Lado derecho: formulario */
        .form-side {
            flex: 1;
            background-color: #1A1C1E;
            padding: 45px 35px;
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .go-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #86EFAC;
            font-size: 13px;
            text-decoration: none;
            margin-bottom: 35px;
            border: 1px solid rgba(134, 239, 172, 0.3);
            padding: 6px 14px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .go-back:hover {
            background: rgba(134, 239, 172, 0.1);
            border-color: #86EFAC;
            color: #86EFAC;
        }

        .form-side h1 {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 35px;
            color: #FFFFFF;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            color: #B0B8C1;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px;
            background-color: #2C2F33;
            border: none;
            border-radius: 8px;
            color: #FFFFFF;
            font-size: 14px;
            outline: none;
            transition: box-shadow 0.3s ease;
        }

        .form-input::placeholder {
            color: #717880;
        }

        .form-input:focus {
            /* box-shadow: 0 0 0 2px #86EFAC; */
            box-shadow: 0 0 0 2px #ffd700;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #B0B8C1;
            font-size: 13px;
        }

        .forgot-link {
            /* color: #86EFAC; */
            color: #ffd700;
            font-size: 13px;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, #ffd700, #ffd700);
            /*background-color: #22C55E;
                color: #FFFFFF;*/
            color: #000;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-bottom: 25px;
        }

        .btn-login:hover {
            background-color: #16A34A;
        }

        .signup-text {
            text-align: center;
            font-size: 13px;
            color: #9098A1;
        }

        .signup-link {
            /* color: #86EFAC; */
            color: #ffd700;
            text-decoration: none;
            font-weight: 500;
        }

        .signup-link:hover {
            text-decoration: underline;
        }

        /* En escritorio mostramos imagen + formulario */
        @media (min-width: 992px) {
            .image-side {
                display: block;
            }

            .form-side {
                padding: 60px 50px;
            }
        }

          /* En pantallas medianas el formulario no queda tan angosto */
        @media (min-width: 768px) and (max-width: 991px) {
            .login-wrapper {
                position: relative;

                min-height: 100vh;
            }

            /* Capa oscura semitransparente encima de la imagen */
            .login-wrapper::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: url('{{ asset('images/fondo768.jpeg') }}') no-repeat center center;
                background-size: cover;
                opacity: 0.60;
                /* 🔹 0.0 = totalmente transparente | 1.0 = opaco */
                z-index: 0;
                pointer-events: none;
                /* No interfiere con clics */

            }

            .form-side {
                max-width: 420px;
                margin: 0 auto;
                border-radius: 24px;
                min-height: auto;
                padding: 50px 40px;
                position: relative;
                z-index: 1;
            }
        }

        /* En móvil */
        /* En móvil */
        @media (max-width: 767px) {
            .login-wrapper {
                position: relative;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            /* ✅ Capa de imagen transparente — SOLO el fondo */
            .login-wrapper::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: url('{{ asset('images/fondoSR.png') }}') no-repeat center center;
                background-size: cover;
                opacity: 0.90;
                /* Solo la imagen tiene transparencia */
                z-index: 0;
                /* Queda atrás */
                pointer-events: none;
                /* No interfiere con clics */
            }

            /* ✅ El formulario arriba SIN opacidad */
            .form-side {
                width: 100%;
                max-width: 380px;
                border-radius: 24px;
                min-height: auto;
                padding: 35px 25px;
                position: relative;
                z-index: 1;
                /* Por encima de la imagen */
                /* Sin opacity → se ve nítido ✅ */
            }
        }
    </style>

    <div class="login-wrapper">
        <!-- Lado Izquierdo — Imagen Decorativa -->
        <div class="image-side"></div>

        <!-- Lado Derecho — Formulario -->
        <div class="form-side">


            <h1>Registro de Usuario</h1>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror"
                        placeholder="Ejm. Juan o Empresa juan" value="{{ old('name') }}" required autocomplete="name"
                        autofocus>
                    @error('name')
                        <span class="text-danger mt-1 d-block" style="font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email"
                        class="form-input @error('email') is-invalid @enderror" placeholder="correo@ejemplo.com"
                        value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <span class="text-danger mt-1 d-block" style="font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password"
                        class="form-input @error('password') is-invalid @enderror" placeholder="Mínimo 6 caracteres"
                        required autocomplete="new-password">
                    @error('password')
                        <span class="text-danger mt-1 d-block" style="font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password-confirm">Confirmar contraseña</label>
                    <input type="password" id="password-confirm" name="password_confirmation" class="form-input" placeholder="Igual a la contraseña" required
                        autocomplete="new-password">
                </div>


                <button type="submit" class="btn-login">Registrar</button>

                <p class="signup-text">
                    ¿Si tienes cuenta?
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="signup-link">Ir a Login</a>
                    @endif
                </p>

            </form>
        </div>
    </div>
@endsection

{{--
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

--}}


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - CineTec</title>

    <style>
        /* ESTILOS GENERALES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* FONDO DEL REGISTRO */
        body {
            font-family: Arial, sans-serif;

            background-color: #102A36;
            background-image:
                linear-gradient(
                    rgba(0, 0, 0, 0.25),
                    rgba(0, 0, 0, 0.25)
                ),
                url("{{ asset('img/login.jpg') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;
            color: #102A36;
        }

        /* TARJETA DEL REGISTRO */
        .register-container {
            width: 100%;
            max-width: 499px;
            padding: 30px 34px;

            background: rgba(255, 255, 255, 0.96);
            border-radius: 22px;

            border-top: 7px solid #F28C45;
            border-bottom: 5px solid #F28C45;

            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);
        }

        /* LOGO */
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo a {
            display: inline-block;
        }

        .logo-imagen {
            display: block;
            width: 210px;
            max-width: 100%;
            height: auto;
            margin: 0 auto 10px;
            transition: transform 0.2s;
        }

        .logo-imagen:hover {
            transform: scale(1.04);
        }

        .logo p {
            color: #214653;
            font-size: 14px;
            font-weight: 600;
        }

        /* TÍTULO */
        h2 {
            text-align: center;
            font-size: 24px;
            color: #102A36;
            margin-bottom: 24px;
        }

        h2::after {
            content: "";
            display: block;
            width: 62px;
            height: 4px;
            background: #F28C45;

            border-radius: 10px;
            margin: 10px auto 0;
        }

        /* CAMPOS DEL FORMULARIO */
        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: bold;
            color: #214653;
        }

        /* CONTENEDOR DE CADA CAMPO */
        .input-container {
            position: relative;
        }

        .input-container svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);

            width: 20px;
            height: 20px;
            color: #214653;
            pointer-events: none;
        }

        input {
            width: 100%;
            padding: 12px 15px 12px 45px;

            border: 1px solid #9EB4BD;
            border-radius: 9px;

            background: white;
            color: #102A36;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #0F9BA8;
            box-shadow: 0 0 0 3px rgba(15, 155, 168, 0.12);
        }

        /* ERRORES DE VALIDACIÓN */
        .error {
            background: rgba(224, 90, 71, 0.12);
            border: 1px solid rgba(224, 90, 71, 0.4);
            border-left: 4px solid #e05a47;

            color: #9c3a2b;
            font-size: 13px;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error p {
            margin-bottom: 5px;
        }

        /* BOTÓN DE REGISTRO */
        button {
            width: 100%;
            padding: 14px;

            background: #F28C45;
            color: white;

            border: none;
            border-radius: 9px;

            font-size: 17px;
            font-weight: bold;
            cursor: pointer;

            transition: background 0.2s;
        }

        button:hover {
            background: #E67832;
        }

        /* PIE DE PÁGINA */
        .footer {
            text-align: center;
            margin-top: 22px;

            color: #214653;
            font-size: 13px;
        }

        .footer a {
            color: #E67832;
            font-weight: bold;
            text-decoration: underline;
        }

        /* ADAPTACIÓN PARA CELULARES */
        @media (max-width: 480px) {
            .register-container {
                padding: 24px 22px;
            }

            .logo-imagen {
                width: 180px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        {{-- LOGO CON ENLACE AL INICIO --}}
        <div class="logo">

            <a href="{{ route('inicio') }}"
               title="Volver al inicio">

                <img
                    src="{{ asset('img/logo_cinetec.png') }}"
                    alt="Logo de CineTec"
                    class="logo-imagen"
                >

            </a>

            <p>Únete a nuestra experiencia de cine</p>

        </div>

        {{-- TÍTULO --}}
        <h2>Crear cuenta</h2>

        {{-- MENSAJES DE ERROR --}}
        @if ($errors->any())
            <div class="error">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>
        @endif

        {{-- FORMULARIO DE REGISTRO --}}
        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            {{-- NOMBRE COMPLETO --}}
            <div class="form-group">

                <label for="name">
                    Nombre completo
                </label>

                <div class="input-container">

                    {{-- Icono de usuario --}}
                    <svg xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                    </svg>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Ingresa tu nombre completo"
                        autocomplete="name"
                        required
                    >

                </div>
            </div>

            {{-- CORREO ELECTRÓNICO --}}
            <div class="form-group">

                <label for="email">
                    Correo electrónico
                </label>

                <div class="input-container">

                    {{-- Icono de correo --}}
                    <svg xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>

                    </svg>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Ingresa tu correo"
                        autocomplete="email"
                        required
                    >

                </div>
            </div>

            {{-- CONTRASEÑA --}}
            <div class="form-group">

                <label for="password">
                    Contraseña
                </label>

                <div class="input-container">

                    {{-- Icono de candado --}}
                    <svg xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                    </svg>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Crea una contraseña"
                        autocomplete="new-password"
                        required
                    >

                </div>
            </div>

            {{-- CONFIRMAR CONTRASEÑA --}}
            <div class="form-group">

                <label for="password_confirmation">
                    Confirmar contraseña
                </label>

                <div class="input-container">

                    {{-- Icono de candado --}}
                    <svg xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                    </svg>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repite tu contraseña"
                        autocomplete="new-password"
                        required
                    >

                </div>
            </div>

            {{-- BOTÓN DE REGISTRO --}}
            <button type="submit">
                Crear cuenta →
            </button>

        </form>

        {{-- ENLACE AL LOGIN --}}
        <div class="footer">

            ¿Ya tienes una cuenta?

            <a href="{{ route('login') }}">
                Inicia sesión
            </a>

        </div>

        {{-- DERECHOS RESERVADOS --}}
        <div class="footer">
            © 2026 CineTec - Todos los derechos reservados
        </div>

    </div>

</body>
</html>

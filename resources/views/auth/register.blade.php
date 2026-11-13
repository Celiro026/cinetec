<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - CineTec</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #102A36, #214653);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #102A36;
        }

        .register-container {
            background: #F6F4EF;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 15px;
            border-top: 5px solid #F28C45;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.3);
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo h1 {
            color: #102A36;
            font-size: 35px;
            margin-bottom: 8px;
        }

        .logo p {
            color: #214653;
            font-size: 14px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 23px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #214653;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #214653;
            border-radius: 7px;
            background: white;
            color: #102A36;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #0F9BA8;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #0F9BA8;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #214653;
        }

        .footer {
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            color: #214653;
        }

        .footer a {
            color: #0F9BA8;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="register-container">

        <div class="logo">
            <h1>CineTec</h1>
            <p>Únete a nuestra experiencia de cine</p>
        </div>

        <h2>Crear cuenta</h2>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nombre completo</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password"
                    name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input type="password" id="password_confirmation"
                    name="password_confirmation" required>
            </div>

            <button type="submit">Registrarme</button>

        </form>

        <div class="footer">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}">Inicia sesión</a>
        </div>

    </div>

</body>
</html>
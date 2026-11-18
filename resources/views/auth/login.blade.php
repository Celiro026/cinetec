
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - CineTec</title>

    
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

    .login-container {
        background: #F6F4EF;
        width: 100%;
        max-width: 420px;
        padding: 40px 35px;
        border-radius: 15px;
        border-top: 5px solid #F28C45;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.3);
    }

    .logo {
        text-align: center;
        margin-bottom: 30px;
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
        color: #102A36;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        color: #214653;
    }

    input {
        width: 100%;
        padding: 13px;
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
    background: rgba(224, 90, 71, 0.12);
    border: 1px solid rgba(224, 90, 71, 0.4);
    border-left: 4px solid #e05a47;
    color: #9c3a2b;
    font-size: 13px;
    padding: 10px 14px;
    border-radius: 8px;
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
        margin-top: 25px;
        color: #214653;
        font-size: 13px;
    }
</style>

</head>

<body>

    <div class="login-container">

        <div class="logo">
            <h1>CineTec</h1>
            <p>Tu experiencia de cine comienza aquí</p>
        </div>

        <h2>Iniciar sesión</h2>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Ingresa tu correo"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Ingresa tu contraseña"
                    required
                >
            </div>

            <button type="submit">Ingresar</button>
        </form>

        <div class="footer">
            © 2026 CineTec - Todos los derechos reservados
        </div>
        <div class="footer">
    ¿No tienes una cuenta?
    <a href="{{ route('register') }}">Regístrate aquí</a>
</div>

    </div>
    

</body>
</html>

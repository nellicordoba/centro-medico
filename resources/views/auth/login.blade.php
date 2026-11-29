
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Centro Médico MedCare</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f7fa;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .login-card {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(23, 74, 120, 0.13);
        }

        .login-image {
    background-image: url("{{ asset('images/medcare.png') }}");
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    min-height: 650px;
}

        .login-form-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px 65px;
        }

        .brand {
            text-align: center;
            margin-bottom: 38px;
        }

        .brand h1 {
            color: #174a78;
            font-size: 30px;
            font-weight: 700;
            margin: 0 0 9px;
        }

        .brand p {
            color: #718096;
            font-size: 14px;
            margin: 0;
        }

        .form-title {
            color: #174a78;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-description {
            color: #718096;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            color: #174a78;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            height: 48px;
            border: 1px solid #d5e0e9;
            border-radius: 9px;
            padding: 0 14px;
            font-size: 14px;
            color: #334155;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35, 137, 184, 0.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #718096;
            cursor: pointer;
            font-size: 13px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 5px 0 27px;
            font-size: 13px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
        }

        .remember-label input {
            accent-color: #174a78;
        }

        .forgot-link {
            color: #2389b8;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .login-footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 35px;
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .status-message {
            color: #087b57;
            background: #e5f7f1;
            border-radius: 8px;
            padding: 11px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        @media (max-width: 850px) {
            .login-container {
                padding: 20px;
            }

            .login-card {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .login-image {
                min-height: 300px;
                background-position: center 35%;
            }

            .login-form-container {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 12px;
            }

            .login-form-container {
                padding: 35px 22px;
            }

            .brand h1 {
                font-size: 25px;
            }

            .remember-row {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <!-- Fotografía del centro médico -->
            <div class="login-image"></div>

            <!-- Formulario de inicio de sesión -->
            <div class="login-form-container">

                <div class="brand">
                    <h1>Centro Médico MedCare</h1>
                    <p>Tu salud, nuestra prioridad</p>
                </div>

                <h2 class="form-title">Bienvenido</h2>
                <p class="form-description">
                    Ingresa tus datos para acceder a tu cuenta.
                </p>

                <!-- Mensaje de sesión -->
                @if (session('status'))
                    <div class="status-message">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Correo electrónico -->
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Ingresa tu correo electrónico"
                            required
                            autofocus
                            autocomplete="username"
                        >

                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Contraseña -->
                    <div class="form-group">
                        <label for="password">Contraseña</label>

                        <div class="password-wrapper">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Ingresa tu contraseña"
                                required
                                autocomplete="current-password"
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword()"
                                id="toggleButton"
                            >
                                Mostrar
                            </button>
                        </div>

                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Recordar sesión y recuperar contraseña -->
                    <div class="remember-row">

                        <label class="remember-label">
                            <input
                                type="checkbox"
                                name="remember"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            Recordarme
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                class="forgot-link"
                                href="{{ route('password.request') }}"
                            >
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif

                    </div>

                    <!-- Botón de ingreso -->
                    <button type="submit" class="login-button">
                        Iniciar sesión
                    </button>

                </form>

                <div class="login-footer">
                    © {{ date('Y') }} Centro Médico MedCare.
                    Todos los derechos reservados.
                </div>

            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.getElementById('toggleButton');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Ocultar';
            } else {
                password.type = 'password';
                button.textContent = 'Mostrar';
            }
        }
    </script>

</body>
</html>

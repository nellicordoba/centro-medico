
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña | MEDCARE</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f1f3f6;
            font-family: inherit;
        }

        .recovery-page {
            width: calc(100% - 40px);
            max-width: 1150px;
            min-height: 570px;
            margin: 45px auto;
            display: flex;
            align-items: stretch;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(23, 74, 120, 0.13);
        }

        /* IMAGEN */
        .recovery-image {
            width: 50%;
            min-height: 570px;
            background: #eaf4fb;
            overflow: hidden;
        }

        .recovery-image img {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 570px;
            object-fit: cover;
            object-position: center;
        }

        /* FORMULARIO */
        .recovery-content {
            width: 50%;
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .recovery-icon {
            width: 65px;
            height: 65px;
            border-radius: 17px;
            background: #eaf4fb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 31px;
            margin-bottom: 22px;
        }

        .recovery-content h1 {
            color: #174a78;
            font-size: 28px;
            font-weight: 800;
            margin: 0 0 12px;
        }

        .recovery-description {
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .recovery-form label {
            display: block;
            color: #174a78;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .recovery-form input {
            display: block;
            width: 100%;
            border: 1px solid #dbe5ee;
            border-radius: 9px;
            padding: 13px 14px;
            color: #263445;
            background: #ffffff;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .recovery-form input:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35, 137, 184, 0.12);
        }

        .recovery-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .recovery-status {
            color: #087b57;
            background: #e5f7f1;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .recovery-button {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 14px 18px;
            border-radius: 9px;
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: .2s;
            margin-top: 24px;
        }

        .recovery-button:hover {
            opacity: .93;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(23, 74, 120, 0.2);
        }

        .recovery-back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #2389b8;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .recovery-back:hover {
            color: #174a78;
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .recovery-page {
                flex-direction: column;
                margin: 20px auto;
            }

            .recovery-image,
            .recovery-content {
                width: 100%;
            }

            .recovery-image {
                min-height: 240px;
                height: 240px;
            }

            .recovery-image img {
                min-height: 240px;
                max-height: 240px;
            }

            .recovery-content {
                padding: 35px 25px;
            }

            .recovery-content h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <main class="recovery-page">

        <!-- IMAGEN -->
        <div class="recovery-image">
            <img
                src="{{ asset('images/recuperar-password.jpg') }}"
                alt="Profesional de salud en un consultorio médico"
            >
        </div>

        <!-- FORMULARIO -->
        <section class="recovery-content">

            <div class="recovery-icon">
                🔐
            </div>

            <h1>Recuperar contraseña</h1>

            <p class="recovery-description">
                ¿Olvidaste tu contraseña?
                Ingresa tu correo electrónico y te enviaremos
                un enlace para crear una nueva.
            </p>

            @if (session('status'))
                <div class="recovery-status">
                    {{ session('status') }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('password.email') }}"
                class="recovery-form"
            >
                @csrf

                <div>
                    <label for="email">Correo electrónico</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Ingresa tu correo electrónico"
                    >

                    @error('email')
                        <p class="recovery-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="recovery-button">
                    Enviar enlace de recuperación
                </button>

            </form>

            <a href="{{ route('login') }}" class="recovery-back">
                ← Volver a iniciar sesión
            </a>

        </section>

    </main>

</body>
</html>
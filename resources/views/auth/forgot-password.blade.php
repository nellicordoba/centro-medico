
<x-guest-layout>

    <style>
        .recovery-page {
            width: calc(100vw - 40px);
            max-width: 1150px;
            position: relative;
            left: 50%;
            transform: translateX(-50%);
            margin: 25px 0;
        }

        .recovery-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(23, 74, 120, 0.13);
            min-height: 570px;
        }

        /* IMAGEN */
        .recovery-image {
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
            margin-bottom: 12px;
        }

        .recovery-description {
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .recovery-form label {
            color: #174a78;
            font-weight: 700;
            font-size: 13px;
        }

        .recovery-form input {
            border: 1px solid #dbe5ee;
            border-radius: 9px;
            padding: 13px 14px;
            width: 100%;
            margin-top: 7px;
            color: #263445;
            transition: .2s;
        }

        .recovery-form input:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35, 137, 184, 0.12);
            outline: none;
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

        .recovery-status {
            margin-bottom: 20px;
        }

        /* DISEÑO RESPONSIVE */
        @media (max-width: 768px) {
            .recovery-layout {
                grid-template-columns: 1fr;
            }

            .recovery-image {
                min-height: 240px;
            }

            .recovery-image img {
                min-height: 240px;
                max-height: 300px;
            }

            .recovery-content {
                padding: 35px 25px;
            }

            .recovery-content h1 {
                font-size: 24px;
            }
        }
    </style>

    <div class="recovery-page">

        <div class="recovery-layout">

            <!-- IMAGEN INDEPENDIENTE -->
            <div class="recovery-image">
                <img
                    src="{{ asset('images/recuperar-password.jpg') }}"
                    alt="Profesional de salud en un consultorio médico"
                >
            </div>

            <!-- FORMULARIO DE RECUPERACIÓN -->
            <div class="recovery-content">

                <div class="recovery-icon">
                    🔐
                </div>

                <h1>Recuperar contraseña</h1>

                <p class="recovery-description">
                    ¿Olvidaste tu contraseña?
                    Ingresa tu correo electrónico y te enviaremos
                    un enlace para crear una nueva.
                </p>

                <!-- MENSAJE DE SESIÓN -->
                <x-auth-session-status
                    class="recovery-status"
                    :status="session('status')"
                />

                <form
                    method="POST"
                    action="{{ route('password.email') }}"
                    class="recovery-form"
                >
                    @csrf

                    <div>
                        <x-input-label
                            for="email"
                            value="Correo electrónico"
                        />

                        <x-text-input
                            id="email"
                            class="block mt-1 w-full"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Ingresa tu correo electrónico"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>

                    <button
                        type="submit"
                        class="recovery-button"
                    >
                        Enviar enlace de recuperación
                    </button>

                </form>

                <a
                    href="{{ route('login') }}"
                    class="recovery-back"
                >
                    ← Volver a iniciar sesión
                </a>

            </div>

        </div>

    </div>

</x-guest-layout>

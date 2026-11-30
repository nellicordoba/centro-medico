<x-app-layout>

    <style>
        .medico-container {
            max-width: 1050px;
            margin: 30px auto;
            padding: 20px;
        }

        .medico-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .medico-header h2 {
            font-size: 26px;
            font-weight: bold;
        }

        .medico-header p {
            color: #e4f2fa;
            margin-top: 7px;
        }

        .formulario-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
        }

        .seccion-titulo {
            color: #174a78;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .seccion-descripcion {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .campos-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .campo label {
            display: block;
            color: #334155;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .campo input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            color: #334155;
            outline: none;
            transition: .2s;
            background: #fff;
        }

        .campo input:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35,137,184,.12);
        }

        .campo input::placeholder {
            color: #94a3b8;
        }

        .campo-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .separador {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 30px 0;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 85px;
        }

        .mostrar-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #2389b8;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .nota-password {
            color: #64748b;
            font-size: 12px;
            margin-top: 7px;
        }

        .acciones-formulario {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 32px;
        }

        .btn-guardar {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-guardar:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        .btn-cancelar {
            background: #e2e8f0;
            color: #334155;
            padding: 12px 24px;
            border-radius: 9px;
            font-weight: bold;
            text-decoration: none;
            transition: .2s;
        }

        .btn-cancelar:hover {
            background: #cbd5e1;
        }

        .icono-seccion {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 9px;
            background: #e6f2f9;
            color: #174a78;
            margin-right: 9px;
        }

        @media(max-width: 650px) {
            .campos-grid {
                grid-template-columns: 1fr;
            }

            .formulario-card {
                padding: 20px;
            }

            .acciones-formulario {
                flex-direction: column;
            }

            .btn-guardar,
            .btn-cancelar {
                text-align: center;
                width: 100%;
            }
        }
    </style>

    <div class="medico-container">

        <!-- ENCABEZADO -->
        <div class="medico-header">
            <h2>Registrar médico</h2>

            <p>
                Registra la información personal y los datos de acceso
                del nuevo profesional médico.
            </p>
        </div>

        <!-- FORMULARIO -->
        <div class="formulario-card">

            <form action="{{ route('medicos.store') }}" method="POST">
                @csrf

                <!-- DATOS PERSONALES -->
                <div class="seccion-titulo">
                    <span class="icono-seccion">✚</span>
                    Información del profesional
                </div>

                <p class="seccion-descripcion">
                    Ingresa los datos personales y profesionales del médico.
                </p>

                <div class="campos-grid">

                    <div class="campo">
                        <label for="nombre">Nombre *</label>

                        <input type="text"
                               id="nombre"
                               name="nombre"
                               value="{{ old('nombre') }}"
                               placeholder="Ej. Carlos"
                               required>

                        @error('nombre')
                            <p class="campo-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="apellido">Apellido *</label>

                        <input type="text"
                               id="apellido"
                               name="apellido"
                               value="{{ old('apellido') }}"
                               placeholder="Ej. Rodríguez"
                               required>

                        @error('apellido')
                            <p class="campo-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="identificacion">Identificación *</label>

                        <input type="text"
                               id="identificacion"
                               name="identificacion"
                               value="{{ old('identificacion') }}"
                               placeholder="Número de identificación"
                               required>

                        @error('identificacion')
                            <p class="campo-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="especialidad">Especialidad *</label>

                        <input type="text"
                               id="especialidad"
                               name="especialidad"
                               value="{{ old('especialidad') }}"
                               placeholder="Ej. Medicina General"
                               required>

                        @error('especialidad')
                            <p class="campo-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="email">Correo electrónico *</label>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="medico@correo.com"
                               required>

                        @error('email')
                            <p class="campo-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="telefono">Teléfono</label>

                        <input type="text"
                               id="telefono"
                               name="telefono"
                               value="{{ old('telefono') }}"
                               placeholder="Número de contacto">

                        @error('telefono')
                            <p class="campo-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <hr class="separador">

                <!-- DATOS DE ACCESO -->
                <div class="seccion-titulo">
                    <span class="icono-seccion">🔒</span>
                    Acceso al sistema
                </div>

                <p class="seccion-descripcion">
                    Define las credenciales que utilizará el médico para ingresar a MEDCARE.
                </p>

                <div class="campos-grid">

                    <div class="campo">
                        <label for="password">Contraseña *</label>

                        <div class="password-wrapper">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Mínimo 8 caracteres"
                                   minlength="8"
                                   autocomplete="new-password"
                                   required>

                            <button type="button"
                                    class="mostrar-password"
                                    onclick="mostrarPassword('password', this)">
                                Mostrar
                            </button>
                        </div>

                        <p class="nota-password">
                            La contraseña debe tener al menos 8 caracteres.
                        </p>

                        @error('password')
                            <p class="campo-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="password_confirmation">
                            Confirmar contraseña *
                        </label>

                        <div class="password-wrapper">
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Repite la contraseña"
                                   minlength="8"
                                   autocomplete="new-password"
                                   required>

                            <button type="button"
                                    class="mostrar-password"
                                    onclick="mostrarPassword('password_confirmation', this)">
                                Mostrar
                            </button>
                        </div>
                    </div>

                </div>

                <!-- BOTONES -->
                <div class="acciones-formulario">

                    <a href="{{ route('medicos.index') }}"
                       class="btn-cancelar">
                        Cancelar
                    </a>

                    <button type="submit" class="btn-guardar">
                        Guardar médico
                    </button>

                </div>

            </form>

        </div>

    </div>

    <script>
        function mostrarPassword(id, boton) {
            const campo = document.getElementById(id);

            if (campo.type === 'password') {
                campo.type = 'text';
                boton.textContent = 'Ocultar';
            } else {
                campo.type = 'password';
                boton.textContent = 'Mostrar';
            }
        }
    </script>

</x-app-layout>


<x-app-layout>

    <style>
        .form-container {
            padding: 30px 0;
        }

        .welcome-box {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: #ffffff;
            padding: 35px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 5px 18px rgba(23, 74, 120, 0.15);
        }

        .welcome-box h1 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome-box p {
            color: #e3f2fd;
            font-size: 15px;
        }

        .form-card {
            background: #ffffff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e8edf3;
        }

        .form-card label {
            display: block;
            color: #174a78;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-card input {
            width: 100%;
            border: 1px solid #dce5ed;
            border-radius: 9px;
            padding: 11px 13px;
            color: #263445;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .form-card input:focus {
            outline: none;
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35,137,184,0.12);
        }

        .form-button {
            display: inline-block;
            background: #174a78;
            color: white;
            padding: 11px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .form-button:hover {
            background: #2389b8;
        }

        .form-button-secondary {
            background: #eaf4fb;
            color: #174a78;
        }

        .form-button-secondary:hover {
            background: #d7eaf7;
            color: #174a78;
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: -12px;
            margin-bottom: 14px;
        }

        @media (max-width: 640px) {
            .welcome-box {
                padding: 25px;
            }

            .welcome-box h1 {
                font-size: 23px;
            }
        }
    </style>

    <div class="form-container">
        <div class="max-w-4xl mx-auto px-6">

            <div class="welcome-box">
                <h1>Registrar paciente</h1>
                <p>
                    Ingresa la información personal del paciente
                    para registrarlo en el centro médico.
                </p>
            </div>

            <div class="form-card">

                <h2 style="font-size:21px; font-weight:800; color:#174a78; margin-bottom:8px;">
                    Información del paciente
                </h2>

                <p style="color:#718096; font-size:14px; margin-bottom:25px;">
                    Completa los campos solicitados para guardar el registro.
                </p>

                <form action="{{ route('recepcionista.pacientes.store') }}" method="POST">
                    @csrf

                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre"
                           value="{{ old('nombre') }}" required>
                    @error('nombre')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido"
                           value="{{ old('apellido') }}" required>
                    @error('apellido')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                    <label for="identificacion">Identificación</label>
                    <input type="text" id="identificacion" name="identificacion"
                           value="{{ old('identificacion') }}" required>
                    @error('identificacion')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}" required>
                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono"
                           value="{{ old('telefono') }}">
                    @error('telefono')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                    <input type="date" id="fecha_nacimiento"
                           name="fecha_nacimiento"
                           max="{{ date('Y-m-d') }}"
                           value="{{ old('fecha_nacimiento') }}">
                    @error('fecha_nacimiento')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                    <div class="flex flex-wrap gap-3 mt-3">
                        <a href="{{ route('recepcionista.pacientes.index') }}"
                           class="form-button form-button-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="form-button">
                            Guardar paciente
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>

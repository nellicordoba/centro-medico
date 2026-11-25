<x-app-layout>

    <style>
        .registro-container {
            max-width: 750px;
            margin: 35px auto;
            padding: 20px;
        }

        .registro-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .registro-header h1 {
            font-size: 27px;
            font-weight: 800;
        }

        .registro-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        .campo {
            margin-bottom: 20px;
        }

        .campo label {
            display: block;
            color: #174a78;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .campo input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
        }

        .campo input:focus {
            outline: none;
            border-color: #2389b8;
        }

        .btn-guardar {
            background: #174a78;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-guardar:hover {
            background: #2389b8;
        }

        .btn-volver {
            display: inline-block;
            color: #174a78;
            text-decoration: none;
            margin-left: 12px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>

    <div class="registro-container">

        <div class="registro-header">
            <h1>Registrar recepcionista</h1>
            <p>Crea una cuenta para el personal de recepción.</p>
        </div>

        <div class="registro-card">

            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf

                <div class="campo">
                    <label for="name">Nombre completo</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nombre del recepcionista"
                        required
                    >
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="correo@ejemplo.com"
                        required
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Mínimo 8 caracteres"
                        required
                    >
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="campo">
                    <label for="password_confirmation">
                        Confirmar contraseña
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repite la contraseña"
                        required
                    >
                </div>

                <button type="submit" class="btn-guardar">
                    Registrar recepcionista
                </button>

                <a href="{{ route('usuarios.index') }}" class="btn-volver">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

</x-app-layout>

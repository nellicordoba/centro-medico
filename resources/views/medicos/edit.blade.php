
<x-app-layout>
    <style>
        .medico-edit-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        .medico-edit-card {
            background: #ffffff;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .medico-edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .medico-edit-field label {
            display: block;
            color: #374151;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .medico-edit-field input {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 11px 14px;
            box-sizing: border-box;
        }

        .medico-edit-field input:focus {
            outline: none;
            border-color: #2389b8;
            box-shadow: 0 0 0 2px rgba(35, 137, 184, 0.15);
        }

        @media (max-width: 640px) {
            .medico-edit-container {
                padding: 24px 16px;
            }

            .medico-edit-card {
                padding: 22px 18px;
            }

            .medico-edit-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }
    </style>

    <div class="medico-edit-container">

        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-800">
                Editar médico
            </h2>
            <p class="text-gray-500 mt-2">
                Modifica la información del profesional médico.
            </p>
        </div>

        <div class="medico-edit-card">

            <form action="{{ route('medicos.update', $medico->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="medico-edit-grid">

                    <div class="medico-edit-field">
                        <label>Nombre</label>
                        <input type="text" name="nombre"
                               value="{{ old('nombre', $medico->nombre) }}"
                               required>
                        @error('nombre')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="medico-edit-field">
                        <label>Apellido</label>
                        <input type="text" name="apellido"
                               value="{{ old('apellido', $medico->apellido) }}"
                               required>
                        @error('apellido')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="medico-edit-field">
                        <label>Identificación</label>
                        <input type="text" name="identificacion"
                               value="{{ old('identificacion', $medico->identificacion) }}"
                               required>
                        @error('identificacion')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="medico-edit-field">
                        <label>Especialidad</label>
                        <input type="text" name="especialidad"
                               value="{{ old('especialidad', $medico->especialidad) }}"
                               required>
                        @error('especialidad')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="medico-edit-field">
                        <label>Correo electrónico</label>
                        <input type="email" name="email"
                               value="{{ old('email', $medico->email) }}"
                               required>
                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="medico-edit-field">
                        <label>Teléfono</label>
                        <input type="text" name="telefono"
                               value="{{ old('telefono', $medico->telefono) }}">
                        @error('telefono')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="flex flex-wrap gap-3 mt-8">

                    <button type="submit"
                            style="background:#2563eb; color:#ffffff; padding:12px 24px; border-radius:8px; font-weight:bold; border:none; cursor:pointer;">
                        Actualizar médico
                    </button>

                    <a href="{{ route('medicos.index') }}"
                       style="background:#6b7280; color:#ffffff; padding:12px 24px; border-radius:8px; font-weight:bold; text-decoration:none; display:inline-block;">
                        Cancelar
                    </a>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>

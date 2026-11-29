
<x-app-layout>
    <style>
        .medicos-table-container {
            overflow-x: auto;
            width: 100%;
        }

        .medicos-table {
            width: 100%;
            min-width: 900px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .medicos-table th,
        .medicos-table td {
            padding: 16px;
            text-align: left;
        }

        .medicos-table th:last-child {
            min-width: 175px;
        }

        .medicos-table td:last-child {
            min-width: 175px;
        }

        .acciones-medico {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .acciones-medico a,
        .acciones-medico button {
            padding: 5px 8px !important;
            font-size: 11px !important;
            border-radius: 5px !important;
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Encabezado -->
            <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        Gestión de médicos
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Administración del personal médico del centro médico.
                    </p>
                </div>

                <a href="{{ route('medicos.create') }}"
                   style="background:#2563eb !important; color:#ffffff !important; padding:12px 20px; border-radius:8px; font-weight:bold; display:inline-block; text-decoration:none; white-space:nowrap;">
                    + Registrar médico
                </a>
            </div>

            <!-- Mensaje de éxito -->
            @if(session('success'))
                <div class="mb-5 p-4 rounded-lg"
                     style="background:#dcfce7; color:#166534;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tabla -->
            <div class="bg-white shadow-md rounded-xl overflow-hidden">
                <div class="medicos-table-container">

                    <table class="medicos-table">

                        <thead style="background:#2563eb; color:#ffffff;">
                            <tr>
                                <th>Nombre</th>
                                <th>Identificación</th>
                                <th>Especialidad</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($medicos as $medico)
                                <tr class="border-b hover:bg-gray-50">

                                    <td class="text-gray-800">
                                        {{ $medico->nombre }} {{ $medico->apellido }}
                                    </td>

                                    <td class="text-gray-800">
                                        {{ $medico->identificacion }}
                                    </td>

                                    <td class="text-gray-800">
                                        {{ $medico->especialidad }}
                                    </td>

                                    <td class="text-gray-800">
                                        {{ $medico->email }}
                                    </td>

                                    <td class="text-gray-800">
                                        {{ $medico->telefono ?? 'No registrado' }}
                                    </td>

                                    <!-- Acciones al final de la tabla -->
                                    <td>
                                        <div class="acciones-medico">

                                            <a href="{{ route('medicos.edit', $medico->id) }}"
                                               style="background:#d97706 !important; color:#ffffff !important; font-weight:bold; text-decoration:none; display:inline-block; white-space:nowrap;">
                                                Editar
                                            </a>

                                            <form action="{{ route('medicos.destroy', $medico->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este médico?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        style="background:#dc2626 !important; color:#ffffff !important; font-weight:bold; border:none; cursor:pointer; white-space:nowrap;">
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500">
                                        No hay médicos registrados todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>

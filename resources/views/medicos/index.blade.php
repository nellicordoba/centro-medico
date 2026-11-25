
<x-app-layout>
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
                <div class="overflow-x-auto">
                    <table class="w-full text-left" style="min-width:900px; border-collapse:collapse;">

                        <thead style="background:#2563eb; color:#ffffff;">
                            <tr>
                                <th class="p-4">Nombre</th>
                                <th class="p-4">Identificación</th>
                                <th class="p-4">Especialidad</th>
                                <th class="p-4">Correo</th>
                                <th class="p-4">Teléfono</th>
                                <th class="p-4">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($medicos as $medico)
                                <tr class="border-b hover:bg-gray-50">

                                    <td class="p-4 text-gray-800">
                                        {{ $medico->nombre }} {{ $medico->apellido }}
                                    </td>

                                    <td class="p-4 text-gray-800">
                                        {{ $medico->identificacion }}
                                    </td>

                                    <td class="p-4 text-gray-800">
                                        {{ $medico->especialidad }}
                                    </td>

                                    <td class="p-4 text-gray-800">
                                        {{ $medico->email }}
                                    </td>

                                    <td class="p-4 text-gray-800">
                                        {{ $medico->telefono ?? 'No registrado' }}
                                    </td>

                                    <td class="p-4">
                                        <div class="flex items-center gap-2">

                                            <a href="{{ route('medicos.edit', $medico->id) }}"
                                               style="background:#d97706 !important; color:#ffffff !important; padding:8px 12px; border-radius:6px; font-weight:bold; text-decoration:none; display:inline-block; white-space:nowrap;">
                                                Editar
                                            </a>

                                            <form action="{{ route('medicos.destroy', $medico->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas eliminar este médico?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        style="background:#dc2626 !important; color:#ffffff !important; padding:8px 12px; border-radius:6px; font-weight:bold; border:none; cursor:pointer; white-space:nowrap;">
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


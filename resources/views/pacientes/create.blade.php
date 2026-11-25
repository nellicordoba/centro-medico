
<x-app-layout>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6">

            <div class="bg-gradient-to-r from-blue-900 to-sky-600 rounded-2xl p-8 text-white shadow-lg mb-8">

                <h2 class="text-3xl font-bold mb-2">
                    Gestión de pacientes
                </h2>

                <p class="text-blue-100">
                    Consulta los pacientes registrados en el centro médico.
                </p>

            </div>

            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-lg p-6">

                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            Pacientes registrados
                        </h3>

                        <p class="text-gray-500 text-sm">
                            Total: {{ $pacientes->count() }} pacientes
                        </p>
                    </div>

                    <div class="flex gap-3">

                        <a href="{{ route('dashboard.recepcionista') }}"
                           class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                            Volver al panel
                        </a>

                        <a href="{{ route('recepcionista.pacientes.create') }}"
                           class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            ✔ Registrar paciente
                        </a>

                    </div>

                </div>

                @if ($pacientes->count() > 0)

                    <div class="overflow-x-auto">

                        <table class="w-full text-left">

                            <thead>
                                <tr class="bg-gray-100 text-gray-700">
                                    <th class="p-4">Nombre</th>
                                    <th class="p-4">Identificación</th>
                                    <th class="p-4">Correo</th>
                                    <th class="p-4">Teléfono</th>
                                    <th class="p-4">Fecha de nacimiento</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($pacientes as $paciente)

                                    <tr class="border-b hover:bg-blue-50">

                                        <td class="p-4 font-semibold text-gray-800">
                                            {{ $paciente->nombre }} {{ $paciente->apellido }}
                                        </td>

                                        <td class="p-4 text-gray-600">
                                            {{ $paciente->identificacion }}
                                        </td>

                                        <td class="p-4 text-gray-600">
                                            {{ $paciente->email }}
                                        </td>

                                        <td class="p-4 text-gray-600">
                                            {{ $paciente->telefono ?? 'No registrado' }}
                                        </td>

                                        <td class="p-4 text-gray-600">
                                            {{ $paciente->fecha_nacimiento
                                                ? \Carbon\Carbon::parse($paciente->fecha_nacimiento)->format('d/m/Y')
                                                : 'No registrada' }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="text-center py-12">

                        <div class="text-5xl mb-4">👥</div>

                        <h3 class="text-xl font-bold text-gray-700">
                            No hay pacientes registrados
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Cuando registres pacientes aparecerán en este listado.
                        </p>

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>

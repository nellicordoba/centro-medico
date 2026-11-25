
<x-app-layout>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-6">

            <div class="bg-white rounded-xl shadow-lg p-8">

                <h2 class="text-2xl font-bold text-gray-800 mb-2">
                    Editar paciente
                </h2>

                <p class="text-gray-500 mb-6">
                    Modifica la información del paciente seleccionado.
                </p>

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pacientes.update', $paciente->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block font-semibold mb-2">
                                Nombre
                            </label>
                            <input type="text" name="nombre"
                                value="{{ old('nombre', $paciente->nombre) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Apellido
                            </label>
                            <input type="text" name="apellido"
                                value="{{ old('apellido', $paciente->apellido) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Identificación
                            </label>
                            <input type="text" name="identificacion"
                                value="{{ old('identificacion', $paciente->identificacion) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Correo electrónico
                            </label>
                            <input type="email" name="email"
                                value="{{ old('email', $paciente->email) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Teléfono
                            </label>
                            <input type="text" name="telefono"
                                value="{{ old('telefono', $paciente->telefono) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">
                                Fecha de nacimiento
                            </label>
                            <input type="date" name="fecha_nacimiento"
                                value="{{ old('fecha_nacimiento', $paciente->fecha_nacimiento) }}"
                                max="{{ date('Y-m-d') }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 mt-8">

                        <a href="{{ route('pacientes.index') }}"
                           class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg">
                            Cancelar
                        </a>

                        <button type="submit"
                            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Guardar cambios
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>

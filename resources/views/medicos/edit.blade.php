
<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto px-6">

            <div class="mb-6">
                <h2 class="text-3xl font-bold text-gray-800">
                    Editar médico
                </h2>
                <p class="text-gray-500 mt-2">
                    Modifica la información del profesional médico.
                </p>
            </div>

            <div class="bg-white shadow-md rounded-xl p-8">

                <form action="{{ route('medicos.update', $medico->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                Nombre
                            </label>
                            <input type="text" name="nombre"
                                   value="{{ old('nombre', $medico->nombre) }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm"
                                   required>
                            @error('nombre')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                Apellido
                            </label>
                            <input type="text" name="apellido"
                                   value="{{ old('apellido', $medico->apellido) }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm"
                                   required>
                            @error('apellido')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                Identificación
                            </label>
                            <input type="text" name="identificacion"
                                   value="{{ old('identificacion', $medico->identificacion) }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm"
                                   required>
                            @error('identificacion')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                Especialidad
                            </label>
                            <input type="text" name="especialidad"
                                   value="{{ old('especialidad', $medico->especialidad) }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm"
                                   required>
                            @error('especialidad')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                Correo electrónico
                            </label>
                            <input type="email" name="email"
                                   value="{{ old('email', $medico->email) }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm"
                                   required>
                            @error('email')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                Teléfono
                            </label>
                            <input type="text" name="telefono"
                                   value="{{ old('telefono', $medico->telefono) }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm">
                            @error('telefono')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex flex-wrap gap-3 mt-8">

                        <button type="submit"
                                style="background:#2563eb !important; color:#ffffff !important; padding:12px 24px; border-radius:8px; font-weight:bold; border:none; cursor:pointer;">
                            Actualizar médico
                        </button>

                        <a href="{{ route('medicos.index') }}"
                           style="background:#6b7280 !important; color:#ffffff !important; padding:12px 24px; border-radius:8px; font-weight:bold; text-decoration:none; display:inline-block;">
                            Cancelar
                        </a>

                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>

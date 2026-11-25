<x-app-layout>

    <div style="padding:30px; max-width:1000px; margin:auto;">

        <div style="margin-bottom:25px;">
            <h1 style="font-size:28px; font-weight:bold; color:#1e3a8a;">
                Editar cita médica
            </h1>

            <p style="color:#64748b;">
                Modifica la información de la cita seleccionada.
            </p>
        </div>

        <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 3px 12px rgba(0,0,0,0.08);">

            @if($errors->any())
                <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px;">
                    <strong>Revisa los siguientes campos:</strong>
                    <ul style="margin-top:8px; padding-left:20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('citas.update', $cita->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px;">

                    <div>
                        <label style="display:block; font-weight:bold; margin-bottom:8px; color:#334155;">
                            Paciente
                        </label>

                        <select name="paciente_id" required
                                style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px;">
                            @foreach($pacientes as $paciente)
                                <option value="{{ $paciente->id }}"
                                    {{ old('paciente_id', $cita->paciente_id) == $paciente->id ? 'selected' : '' }}>
                                    {{ $paciente->nombre }} {{ $paciente->apellido }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label style="display:block; font-weight:bold; margin-bottom:8px; color:#334155;">
                            Médico
                        </label>

                        <select name="medico_id" required
                                style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px;">
                            @foreach($medicos as $medico)
                                <option value="{{ $medico->id }}"
                                    {{ old('medico_id', $cita->medico_id) == $medico->id ? 'selected' : '' }}>
                                    Dr. {{ $medico->nombre }} {{ $medico->apellido }} - {{ $medico->especialidad }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label style="display:block; font-weight:bold; margin-bottom:8px; color:#334155;">
                            Fecha
                        </label>

                        <input type="date" name="fecha"
                               value="{{ old('fecha', \Carbon\Carbon::parse($cita->fecha)->format('Y-m-d')) }}"
                               required
                               style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px;">
                    </div>

                    <div>
                        <label style="display:block; font-weight:bold; margin-bottom:8px; color:#334155;">
                            Hora
                        </label>

                        <input type="time" name="hora"
                               value="{{ old('hora', substr($cita->hora, 0, 5)) }}"
                               required
                               style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px;">
                    </div>

                    <div style="grid-column:1 / -1;">
                        <label style="display:block; font-weight:bold; margin-bottom:8px; color:#334155;">
                            Motivo de la consulta
                        </label>

                        <textarea name="motivo" rows="4" required
                                  style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px;">{{ old('motivo', $cita->motivo) }}</textarea>
                    </div>

                    <div style="grid-column:1 / -1;">
                        <label style="display:block; font-weight:bold; margin-bottom:8px; color:#334155;">
                            Estado de la cita
                        </label>

                        <select name="estado" required
                                style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px;">

                            <option value="pendiente" {{ old('estado', $cita->estado) == 'pendiente' ? 'selected' : '' }}>
                                Pendiente
                            </option>

                            <option value="confirmada" {{ old('estado', $cita->estado) == 'confirmada' ? 'selected' : '' }}>
                                Confirmada
                            </option>

                            <option value="cancelada" {{ old('estado', $cita->estado) == 'cancelada' ? 'selected' : '' }}>
                                Cancelada
                            </option>

                            <option value="completada" {{ old('estado', $cita->estado) == 'completada' ? 'selected' : '' }}>
                                Completada
                            </option>

                        </select>
                    </div>

                </div>

                <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:25px; flex-wrap:wrap;">

                    <a href="{{ route('citas.index') }}"
                       style="background:#64748b; color:white; padding:12px 20px; border-radius:8px; text-decoration:none;">
                        Cancelar
                    </a>

                    <button type="submit"
                            style="background:#2563eb; color:white; padding:12px 20px; border:none; border-radius:8px; font-weight:bold; cursor:pointer;">
                        Guardar cambios
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>

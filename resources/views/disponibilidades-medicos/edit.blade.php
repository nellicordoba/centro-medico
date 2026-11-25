<x-app-layout>

    <style>
        .form-container {
            max-width: 850px;
            margin: 35px auto;
            padding: 20px;
        }

        .form-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 28px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .campo label {
            color: #174a78;
            font-weight: 600;
        }

        .campo input, .campo select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
        }

        .campo-completo {
            grid-column: 1 / -1;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        .estado {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            color: #174a78;
            font-weight: 600;
        }

        .botones {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-guardar {
            background: #174a78;
            color: white;
            padding: 12px 22px;
            border-radius: 9px;
            font-weight: bold;
        }

        .btn-volver {
            background: #e2e8f0;
            color: #334155;
            padding: 12px 22px;
            border-radius: 9px;
            text-decoration: none;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="form-container">

        <div class="form-header">
            <h2 style="font-size:25px;font-weight:bold;">
                Editar disponibilidad médica
            </h2>

            <p style="margin-top:8px;color:#e4f2fa;">
                Modifica la configuración del horario seleccionado.
            </p>
        </div>

        <div class="form-card">

            @if($errors->any())
                <div style="background:#fee2e2;color:#991b1b;padding:15px;border-radius:9px;margin-bottom:20px;">
                    <strong>Revisa los siguientes errores:</strong>
                    <ul style="padding-left:20px;margin-top:8px;list-style:disc;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('disponibilidades-medicos.update', $disponibilidad->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="campo campo-completo">
                        <label for="medico_id">Médico</label>

                        <select name="medico_id" id="medico_id" required>
                            @foreach($medicos as $medico)
                                <option value="{{ $medico->id }}"
                                    {{ old('medico_id', $disponibilidad->medico_id) == $medico->id ? 'selected' : '' }}>
                                    {{ $medico->nombre }} {{ $medico->apellido }}
                                    - {{ $medico->especialidad }}
                                </option>
                            @endforeach
                        </select>

                        @error('medico_id')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="dia_semana">Día de atención</label>

                        <select name="dia_semana" id="dia_semana" required>
                            @php
                                $dias = [
                                    1 => 'Lunes',
                                    2 => 'Martes',
                                    3 => 'Miércoles',
                                    4 => 'Jueves',
                                    5 => 'Viernes',
                                    6 => 'Sábado',
                                    0 => 'Domingo'
                                ];
                            @endphp

                            @foreach($dias as $numero => $dia)
                                <option value="{{ $numero }}"
                                    {{ old('dia_semana', $disponibilidad->dia_semana) == $numero ? 'selected' : '' }}>
                                    {{ $dia }}
                                </option>
                            @endforeach
                        </select>

                        @error('dia_semana')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="duracion_consulta">Duración de consulta</label>

                        <select name="duracion_consulta" id="duracion_consulta" required>
                            @foreach([10, 15, 20, 30, 45, 60, 90, 120] as $minutos)
                                <option value="{{ $minutos }}"
                                    {{ old('duracion_consulta', $disponibilidad->duracion_consulta) == $minutos ? 'selected' : '' }}>
                                    {{ $minutos }} minutos
                                </option>
                            @endforeach
                        </select>

                        @error('duracion_consulta')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="hora_inicio">Hora de inicio</label>

                        <input type="time" name="hora_inicio" id="hora_inicio"
                               value="{{ old('hora_inicio', \Carbon\Carbon::parse($disponibilidad->hora_inicio)->format('H:i')) }}"
                               required>

                        @error('hora_inicio')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="hora_fin">Hora de finalización</label>

                        <input type="time" name="hora_fin" id="hora_fin"
                               value="{{ old('hora_fin', \Carbon\Carbon::parse($disponibilidad->hora_fin)->format('H:i')) }}"
                               required>

                        @error('hora_fin')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="estado">
                    <input type="hidden" name="activo" value="0">

                    <input type="checkbox" name="activo" id="activo" value="1"
                        {{ old('activo', $disponibilidad->activo) ? 'checked' : '' }}>

                    <label for="activo">Horario activo</label>
                </div>

                @error('activo')
                    <span class="error">{{ $message }}</span>
                @enderror

                <div class="botones">
                    <button type="submit" class="btn-guardar">
                        Actualizar horario
                    </button>

                    <a href="{{ route('disponibilidades-medicos.index') }}"
                       class="btn-volver">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

</x-app-layout>
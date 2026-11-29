
<x-app-layout>

    <style>
        .recepcion-container {
            padding: 30px 0;
        }

        .welcome-box {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px rgba(0,0,0,.12);
        }

        .welcome-box h1 {
            font-size: 27px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 28px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            color: #174a78;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e0;
            border-radius: 8px;
            color: #465569;
            background: white;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35,137,184,.12);
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 5px;
        }

        .alerta {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
            background: #f8d7da;
            color: #721c24;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #174a78;
            color: white;
        }

        .btn-primary:hover {
            background: #2389b8;
        }

        .btn-secondary {
            background: #e8edf2;
            color: #465569;
        }

        .btn-secondary:hover {
            background: #d8e1e9;
        }

        .info {
            background: #edf5fb;
            color: #174a78;
            padding: 14px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 22px;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .welcome-box {
                padding: 22px;
            }

            .welcome-box h1 {
                font-size: 22px;
            }

            .content-card {
                padding: 18px;
            }
        }
    </style>

    <div class="recepcion-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="welcome-box">
                <h1>Registrar nueva cita</h1>
                <p>Asigna una cita a un paciente con el médico correspondiente.</p>
            </div>

            @if($errors->any())
                <div class="alerta">
                    <strong>No se pudo registrar la cita.</strong>
                    <ul class="list-disc ml-5 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="content-card">

                <div class="info">
                    Selecciona el paciente, el médico y el horario. El sistema comprobará que el médico y el paciente no tengan otra cita en ese mismo horario.
                </div>

                <form action="{{ route('recepcionista.citas.guardar') }}" method="POST">
                    @csrf

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="paciente_id">Paciente</label>
                            <select name="paciente_id" id="paciente_id" required>
                                <option value="">Seleccionar paciente</option>
                                @foreach($pacientes as $paciente)
                                    <option value="{{ $paciente->id }}"
                                        {{ old('paciente_id') == $paciente->id ? 'selected' : '' }}>
                                        {{ $paciente->nombre }} {{ $paciente->apellido }}
                                        - {{ $paciente->identificacion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="medico_id">Médico</label>
                            <select name="medico_id" id="medico_id" required>
                                <option value="">Seleccionar médico</option>
                                @foreach($medicos as $medico)
                                    <option value="{{ $medico->id }}"
                                        {{ old('medico_id') == $medico->id ? 'selected' : '' }}>
                                        Dr. {{ $medico->nombre }} {{ $medico->apellido }}
                                        - {{ $medico->especialidad }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="fecha">Fecha de la cita</label>
                            <input
                                type="date"
                                name="fecha"
                                id="fecha"
                                min="{{ now()->toDateString() }}"
                                value="{{ old('fecha') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="hora">Hora de la cita</label>
                            <input
                                type="time"
                                name="hora"
                                id="hora"
                                value="{{ old('hora') }}"
                                required
                            >
                        </div>

                        <div class="form-group full">
                            <label for="motivo">Observación (opcional)</label>
                            <textarea
                                name="motivo"
                                id="motivo"
                                rows="3"
                                maxlength="255"
                                placeholder="Observaciones adicionales de la cita..."
                            >{{ old('motivo') }}</textarea>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            Registrar cita
                        </button>

                        <a href="{{ route('recepcionista.citas') }}" class="btn btn-secondary">
                            Volver a gestión de citas
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>

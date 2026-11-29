
<x-app-layout>

    <style>
        .consulta-container {
            padding: 30px 0;
        }

        .consulta-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px rgba(0,0,0,.12);
        }

        .consulta-header h1 {
            font-size: 27px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .consulta-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        .patient-info {
            background: #edf5fb;
            border-left: 4px solid #174a78;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 25px;
            color: #465569;
        }

        .field-group {
            margin-bottom: 22px;
        }

        .field-group label {
            display: block;
            font-weight: 600;
            color: #174a78;
            margin-bottom: 8px;
        }

        .field-group input,
        .field-group textarea {
            width: 100%;
            border: 1px solid #d1dbe5;
            border-radius: 8px;
            padding: 12px 14px;
            color: #263449;
        }

        .field-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .field-group input:focus,
        .field-group textarea:focus {
            outline: none;
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35,137,184,.12);
        }

        .btn-primary {
            background: #174a78;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #2389b8;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .error-message {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>

    <div class="consulta-container">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="consulta-header">
                <h1>Registrar consulta médica</h1>
                <p>Registra la atención médica realizada al paciente.</p>
            </div>

            <div class="consulta-card">

                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Información de la atención
                </h2>

                <div class="patient-info">
                    <p>
                        <strong>Paciente:</strong>
                        {{ $cita->paciente->nombre }}
                        {{ $cita->paciente->apellido }}
                    </p>

                    <p class="mt-2">
                        <strong>Identificación:</strong>
                        {{ $cita->paciente->identificacion }}
                    </p>

                    <p class="mt-2">
                        <strong>Fecha de la cita:</strong>
                        {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                    </p>

                    <p class="mt-2">
                        <strong>Hora:</strong>
                        {{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }}
                    </p>

                    <p class="mt-2">
                        <strong>Motivo:</strong>
                        {{ $cita->motivo ?: 'No especificado' }}
                    </p>
                </div>

                <form action="{{ route('consultas.store', $cita->id) }}"
                      method="POST">

                    @csrf

                    <div class="field-group">
                        <label for="diagnostico">Diagnóstico *</label>

                        <input
                            type="text"
                            id="diagnostico"
                            name="diagnostico"
                            value="{{ old('diagnostico') }}"
                            placeholder="Escribe el diagnóstico"
                            maxlength="255"
                            required
                        >

                        @error('diagnostico')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="tratamiento">Tratamiento</label>

                        <textarea
                            id="tratamiento"
                            name="tratamiento"
                            placeholder="Describe el tratamiento indicado..."
                        >{{ old('tratamiento') }}</textarea>

                        @error('tratamiento')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="observaciones">Observaciones</label>

                        <textarea
                            id="observaciones"
                            name="observaciones"
                            placeholder="Agrega observaciones adicionales..."
                        >{{ old('observaciones') }}</textarea>

                        @error('observaciones')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap gap-3 mt-8">

                        <button type="submit" class="btn-primary">
                            Guardar consulta
                        </button>

                        <a href="{{ route('medico.mis-citas') }}"
                           class="btn-secondary">
                            Cancelar
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>

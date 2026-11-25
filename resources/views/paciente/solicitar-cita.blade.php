<x-app-layout>

    <style>
        .cita-container {
            max-width: 850px;
            margin: 30px auto;
            padding: 20px;
        }

        .cita-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .cita-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #174a78;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
        }

        .form-control:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35,137,184,0.12);
        }

        .btn-primary {
            background: #17649a;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #124d78;
        }

        .btn-secondary {
            display: inline-block;
            background: #e5e7eb;
            color: #374151;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            margin-left: 8px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .field-error {
            color: #b91c1c;
            font-size: 13px;
            margin-top: 6px;
        }

        @media (max-width: 600px) {
            .cita-container {
                padding: 12px;
            }

            .cita-card {
                padding: 20px;
            }

            .btn-secondary {
                margin: 10px 0 0;
            }
        }
    </style>

    <div class="cita-container">

        <div class="cita-header">
            <h2 style="font-size: 25px; font-weight: bold;">
                Solicitar una cita médica
            </h2>

            <p style="margin-top: 8px;">
                Selecciona la especialidad, el médico, la fecha y la hora.
                Verificaremos la disponibilidad antes de registrar tu solicitud.
            </p>
        </div>

        <div class="cita-card">

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <strong>No fue posible registrar la cita.</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('citas.paciente.guardar') }}">
                @csrf

                <div class="form-group">
                    <label>Nombre del paciente</label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $paciente->nombre }} {{ $paciente->apellido }}"
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label for="especialidad">Seleccionar especialidad</label>

                    <select
                        name="especialidad"
                        id="especialidad"
                        class="form-control"
                        required
                    >
                        <option value="">Selecciona una especialidad</option>

                        @foreach ($medicos->pluck('especialidad')->unique()->sort() as $especialidad)
                            <option
                                value="{{ $especialidad }}"
                                {{ old('especialidad') == $especialidad ? 'selected' : '' }}
                            >
                                {{ $especialidad }}
                            </option>
                        @endforeach
                    </select>

                    @error('especialidad')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="medico_id">Seleccionar médico</label>

                    <select
                        name="medico_id"
                        id="medico_id"
                        class="form-control"
                        required
                        disabled
                    >
                        <option value="">Primero selecciona una especialidad</option>

                        @foreach ($medicos as $item)
                            <option
                                value="{{ $item->id }}"
                                data-especialidad="{{ $item->especialidad }}"
                                {{ old('medico_id') == $item->id ? 'selected' : '' }}
                            >
                                Dr. {{ $item->nombre }} {{ $item->apellido }}
                            </option>
                        @endforeach
                    </select>

                    @error('medico_id')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha de la cita</label>

                    <input
                        type="date"
                        name="fecha"
                        id="fecha"
                        class="form-control"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('fecha') }}"
                        required
                    >

                    @error('fecha')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="hora">Hora de la cita</label>

                    <input
                        type="time"
                        name="hora"
                        id="hora"
                        class="form-control"
                        value="{{ old('hora') }}"
                        required
                    >

                    @error('hora')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-top: 25px;">
                    <button type="submit" class="btn-primary">
                        Solicitar cita
                    </button>

                    <a href="{{ route('dashboard.paciente') }}" class="btn-secondary">
                        Volver
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const especialidad = document.getElementById('especialidad');
            const medico = document.getElementById('medico_id');

            const opcionesMedicos = Array.from(
                medico.querySelectorAll('option[data-especialidad]')
            ).map(function (opcion) {
                return opcion.cloneNode(true);
            });

            const medicoAnterior = opcionesMedicos.find(function (opcion) {
                return opcion.selected;
            });

            const idMedicoAnterior = medicoAnterior
                ? medicoAnterior.value
                : '';

            function filtrarMedicos() {

                const seleccion = especialidad.value;

                medico.innerHTML = '';

                const opcionInicial = document.createElement('option');
                opcionInicial.value = '';

                if (!seleccion) {
                    opcionInicial.textContent = 'Primero selecciona una especialidad';
                    medico.appendChild(opcionInicial);
                    medico.disabled = true;
                    return;
                }

                opcionInicial.textContent = 'Selecciona un médico';
                medico.appendChild(opcionInicial);

                let cantidad = 0;

                opcionesMedicos.forEach(function (opcion) {

                    if (opcion.dataset.especialidad === seleccion) {

                        const nuevaOpcion = opcion.cloneNode(true);

                        if (nuevaOpcion.value === idMedicoAnterior) {
                            nuevaOpcion.selected = true;
                        }

                        medico.appendChild(nuevaOpcion);
                        cantidad++;
                    }
                });

                if (cantidad === 0) {
                    opcionInicial.textContent =
                        'No hay médicos registrados en esta especialidad';

                    medico.disabled = true;
                } else {
                    medico.disabled = false;
                }
            }

            especialidad.addEventListener('change', filtrarMedicos);

            filtrarMedicos();

        });
    </script>

</x-app-layout>

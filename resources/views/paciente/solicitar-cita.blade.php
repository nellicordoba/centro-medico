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
            background: white;
        }

        .form-control:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35,137,184,0.12);
        }

        .form-control:disabled {
            background: #f3f4f6;
            cursor: not-allowed;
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

        .availability-message {
            color: #64748b;
            font-size: 13px;
            margin-top: 7px;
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
                Solo se mostrarán los horarios disponibles del médico.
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

                    <select
                        name="hora"
                        id="hora"
                        class="form-control"
                        required
                        disabled
                    >
                        <option value="">Primero selecciona un médico y una fecha</option>
                    </select>

                    <div id="mensaje-horarios" class="availability-message">
                        Selecciona un médico y una fecha para consultar sus horarios.
                    </div>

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
            const fecha = document.getElementById('fecha');
            const hora = document.getElementById('hora');
            const mensaje = document.getElementById('mensaje-horarios');

            const opcionesMedicos = Array.from(
                medico.querySelectorAll('option[data-especialidad]')
            ).map(function (opcion) {
                return opcion.cloneNode(true);
            });

            const idMedicoAnterior = @json(old('medico_id'));
            const horaAnterior = @json(old('hora'));

            function filtrarMedicos() {

                const seleccion = especialidad.value;

                medico.innerHTML = '';

                const opcionInicial = document.createElement('option');
                opcionInicial.value = '';

                if (!seleccion) {
                    opcionInicial.textContent = 'Primero selecciona una especialidad';
                    medico.appendChild(opcionInicial);
                    medico.disabled = true;
                    limpiarHoras();
                    return;
                }

                opcionInicial.textContent = 'Selecciona un médico';
                medico.appendChild(opcionInicial);

                let cantidad = 0;

                opcionesMedicos.forEach(function (opcion) {

                    if (opcion.dataset.especialidad === seleccion) {

                        const nuevaOpcion = opcion.cloneNode(true);

                        if (nuevaOpcion.value == idMedicoAnterior) {
                            nuevaOpcion.selected = true;
                        }

                        medico.appendChild(nuevaOpcion);
                        cantidad++;
                    }
                });

                medico.disabled = cantidad === 0;

                if (cantidad === 0) {
                    opcionInicial.textContent =
                        'No hay médicos registrados en esta especialidad';
                }
            }

            function limpiarHoras(texto = 'Primero selecciona un médico y una fecha') {

                hora.innerHTML = '';

                const opcion = document.createElement('option');
                opcion.value = '';
                opcion.textContent = texto;

                hora.appendChild(opcion);
                hora.disabled = true;
            }

            async function cargarHorarios() {

                const medicoId = medico.value;
                const fechaSeleccionada = fecha.value;

                if (!medicoId || !fechaSeleccionada) {
                    limpiarHoras();
                    mensaje.textContent =
                        'Selecciona un médico y una fecha para consultar sus horarios.';
                    return;
                }

                limpiarHoras('Consultando disponibilidad...');
                mensaje.textContent = 'Consultando horarios del médico...';

                try {

                    const url = new URL(
                        @json(route('citas.horarios-disponibles')),
                        window.location.origin
                    );

                    url.searchParams.set('medico_id', medicoId);
                    url.searchParams.set('fecha', fechaSeleccionada);

                    const respuesta = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const datos = await respuesta.json();

                    if (!respuesta.ok) {
                        throw new Error(datos.message || 'No se pudieron consultar los horarios.');
                    }

                    hora.innerHTML = '';

                    const inicial = document.createElement('option');
                    inicial.value = '';
                    inicial.textContent = 'Selecciona una hora';
                    hora.appendChild(inicial);

                    if (!datos.horarios || datos.horarios.length === 0) {
                        inicial.textContent = 'No hay horarios disponibles para esta fecha';
                        hora.disabled = true;
                        mensaje.textContent =
                            datos.message || 'El médico no tiene espacios disponibles para esta fecha.';
                        return;
                    }

                    datos.horarios.forEach(function (horario) {

                        const opcion = document.createElement('option');

                        opcion.value = horario;
                        opcion.textContent = horario;

                        if (horario === horaAnterior) {
                            opcion.selected = true;
                        }

                        hora.appendChild(opcion);
                    });

                    hora.disabled = false;
                    mensaje.textContent =
                        'Selecciona uno de los horarios disponibles.';

                } catch (error) {

                    limpiarHoras('No se pudieron cargar los horarios');
                    mensaje.textContent = error.message;
                }
            }

            especialidad.addEventListener('change', function () {
                filtrarMedicos();
                limpiarHoras();
                mensaje.textContent =
                    'Selecciona un médico y una fecha para consultar sus horarios.';
            });

            medico.addEventListener('change', function () {
                cargarHorarios();
            });

            fecha.addEventListener('change', function () {
                cargarHorarios();
            });

            filtrarMedicos();

            if (medico.value && fecha.value) {
                cargarHorarios();
            }

        });
    </script>

</x-app-layout>

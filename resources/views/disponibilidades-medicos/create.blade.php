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

        .campo input,
        .campo select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
        }

        .campo input:focus,
        .campo select:focus {
            border-color: #2389b8;
            outline: none;
            box-shadow: 0 0 0 2px rgba(35,137,184,.12);
        }

        .campo-completo {
            grid-column: 1 / -1;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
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
            cursor: pointer;
            border: none;
        }

        .btn-volver {
            background: #e2e8f0;
            color: #334155;
            padding: 12px 22px;
            border-radius: 9px;
            text-decoration: none;
        }

        .ayuda {
            color: #64748b;
            font-size: 13px;
        }

        .dias-dropdown {
            position: relative;
        }

        .dias-boton {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #334155;
            text-align: left;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            min-height: 46px;
        }

        .dias-boton:focus {
            border-color: #2389b8;
            outline: none;
            box-shadow: 0 0 0 2px rgba(35,137,184,.12);
        }

        .dias-menu {
            display: none;
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            width: 100%;
            background: white;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            box-shadow: 0 5px 15px rgba(0,0,0,.12);
            padding: 10px;
            z-index: 50;
        }

        .dias-menu.activo {
            display: block;
        }

        .dias-acciones {
            display: flex;
            justify-content: space-between;
            padding: 5px 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 5px;
        }

        .dias-acciones button {
            color: #174a78;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .dia-opcion {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 8px;
            border-radius: 7px;
            color: #334155;
            cursor: pointer;
            font-weight: 500;
        }

        .dia-opcion:hover {
            background: #edf6fb;
        }

        .dia-opcion input {
            width: 17px;
            height: 17px;
            accent-color: #2389b8;
            cursor: pointer;
        }

        .horario-info {
            grid-column: 1 / -1;
            background: #edf6fb;
            border-left: 4px solid #2389b8;
            padding: 15px;
            border-radius: 9px;
            color: #174a78;
            font-size: 14px;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .campo-completo,
            .horario-info {
                grid-column: 1;
            }
        }
    </style>

    <div class="form-container">

        <div class="form-header">
            <h2 style="font-size:25px;font-weight:bold;">
                Registrar disponibilidad médica
            </h2>

            <p style="margin-top:8px;color:#e4f2fa;">
                Configura los días y horarios de atención de cada médico.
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

            <form action="{{ route('disponibilidades-medicos.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="campo campo-completo">
                        <label for="medico_id">Médico</label>

                        <select name="medico_id" id="medico_id" required>
                            <option value="">Selecciona un médico</option>

                            @foreach($medicos as $medico)
                                <option value="{{ $medico->id }}"
                                    {{ old('medico_id') == $medico->id ? 'selected' : '' }}>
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
                        <label>Días de atención</label>

                        <div class="dias-dropdown">

                            <button type="button"
                                class="dias-boton"
                                id="diasBoton"
                                aria-expanded="false">

                                <span id="diasTexto">Selecciona los días</span>
                                <span id="diasFlecha">▼</span>
                            </button>

                            <div class="dias-menu" id="diasMenu">

                                <div class="dias-acciones">
                                    <button type="button" id="seleccionarTodos">
                                        Seleccionar todos
                                    </button>

                                    <button type="button" id="limpiarDias">
                                        Limpiar
                                    </button>
                                </div>

                                @php
                                    $diasSeleccionados = array_map(
                                        'intval',
                                        old('dias_semana', [])
                                    );

                                    $dias = [
                                        1 => 'Lunes',
                                        2 => 'Martes',
                                        3 => 'Miércoles',
                                        4 => 'Jueves',
                                        5 => 'Viernes',
                                        6 => 'Sábado',
                                    ];
                                @endphp

                                @foreach($dias as $numero => $nombre)
                                    <label class="dia-opcion">
                                        <input
                                            type="checkbox"
                                            name="dias_semana[]"
                                            value="{{ $numero }}"
                                            class="dia-checkbox"
                                            {{ in_array($numero, $diasSeleccionados) ? 'checked' : '' }}
                                        >
                                        {{ $nombre }}
                                    </label>
                                @endforeach

                            </div>
                        </div>

                        <span class="ayuda">
                            Puedes seleccionar varios días.
                        </span>

                        @error('dias_semana')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="duracion_consulta">
                            Duración de cada consulta
                        </label>

                        <select name="duracion_consulta" id="duracion_consulta" required>
                            @foreach([10, 15, 20, 30, 45, 60, 90, 120] as $minutos)
                                <option value="{{ $minutos }}"
                                    {{ old('duracion_consulta', 30) == $minutos ? 'selected' : '' }}>
                                    {{ $minutos }} minutos
                                </option>
                            @endforeach
                        </select>

                        @error('duracion_consulta')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo campo-completo">
                        <label for="hora_inicio">Hora de inicio</label>

                        <input
                            type="time"
                            name="hora_inicio"
                            id="hora_inicio"
                            value="{{ old('hora_inicio', '06:00') }}"
                            required
                        >

                        <span class="ayuda">
                            Cada médico puede tener su propia hora de inicio.
                        </span>

                        @error('hora_inicio')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="horario-info">
                        <strong>Horarios de cierre establecidos</strong>

                        <p style="margin-top:8px;">
                            Lunes a viernes: 5:00 p. m.
                        </p>

                        <p>Sábados: 12:00 p. m.</p>

                        <p>Domingos: no hay atención.</p>

                        <p style="margin-top:8px;">
                            La hora de cierre se asignará automáticamente según el día seleccionado.
                        </p>
                    </div>

                </div>

                <div class="botones">
                    <button type="submit" class="btn-guardar">
                        Guardar disponibilidad
                    </button>

                    <a href="{{ route('disponibilidades-medicos.index') }}"
                       class="btn-volver">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const boton = document.getElementById('diasBoton');
            const menu = document.getElementById('diasMenu');
            const texto = document.getElementById('diasTexto');
            const flecha = document.getElementById('diasFlecha');

            const checkboxes = document.querySelectorAll('.dia-checkbox');

            function actualizarTexto() {
                const seleccionados = Array.from(checkboxes)
                    .filter(check => check.checked)
                    .map(check => check.parentElement.textContent.trim());

                texto.textContent = seleccionados.length
                    ? seleccionados.join(', ')
                    : 'Selecciona los días';
            }

            boton.addEventListener('click', function () {
                const abierto = menu.classList.toggle('activo');

                boton.setAttribute('aria-expanded', abierto);
                flecha.textContent = abierto ? '▲' : '▼';
            });

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', actualizarTexto);
            });

            document.getElementById('seleccionarTodos').addEventListener('click', function () {
                checkboxes.forEach(check => check.checked = true);
                actualizarTexto();
            });

            document.getElementById('limpiarDias').addEventListener('click', function () {
                checkboxes.forEach(check => check.checked = false);
                actualizarTexto();
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('.dias-dropdown')) {
                    menu.classList.remove('activo');
                    boton.setAttribute('aria-expanded', 'false');
                    flecha.textContent = '▼';
                }
            });

            actualizarTexto();
        });
    </script>

</x-app-layout>

<x-app-layout>

    <style>
        .horarios-container {
            max-width: 1250px;
            margin: 30px auto;
            padding: 20px;
        }

        .horarios-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .horarios-header h2 {
            font-size: 25px;
            font-weight: bold;
        }

        .horarios-header p {
            margin-top: 8px;
            color: #e4f2fa;
        }

        .btn-nuevo {
            display: inline-block;
            background: white;
            color: #174a78;
            padding: 11px 20px;
            border-radius: 9px;
            font-weight: bold;
            margin-top: 18px;
            text-decoration: none;
        }

        .tabla-container {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        .medico-acordeon {
            border: 1px solid #dbe5ed;
            border-radius: 12px;
            margin-bottom: 13px;
            overflow: hidden;
        }

        .medico-acordeon summary {
            list-style: none;
            cursor: pointer;
            padding: 18px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: #f4f8fb;
            transition: background .2s;
        }

        .medico-acordeon summary::-webkit-details-marker {
            display: none;
        }

        .medico-acordeon summary:hover {
            background: #eaf3f9;
        }

        .medico-info strong {
            display: block;
            color: #174a78;
            font-size: 16px;
        }

        .medico-info span {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-top: 4px;
        }

        .medico-derecha {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cantidad-dias {
            background: #dbeafe;
            color: #174a78;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .flecha {
            color: #174a78;
            font-size: 20px;
            transition: transform .2s;
        }

        .medico-acordeon[open] .flecha {
            transform: rotate(180deg);
        }

        .contenido-horarios {
            padding: 18px 20px;
            background: white;
        }

        .fila-dia {
            display: grid;
            grid-template-columns: 1fr 1.5fr 1fr 1fr;
            gap: 12px;
            align-items: center;
            padding: 13px 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        .fila-dia:last-child {
            border-bottom: none;
        }

        .nombre-dia {
            color: #174a78;
            font-weight: bold;
        }

        .horario-texto {
            color: #334155;
        }

        .duracion-texto {
            color: #64748b;
            font-size: 13px;
        }

        .estado-activo {
            color: #15803d;
            background: #dcfce7;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .estado-inactivo {
            color: #b91c1c;
            background: #fee2e2;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .acciones-dia {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .accion {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
        }

        .editar {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .ver {
            background: #e0f2fe;
            color: #0369a1;
        }

        .eliminar {
            background: #fee2e2;
            color: #b91c1c;
            border: none;
            cursor: pointer;
        }

        .mensaje {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .vacio {
            text-align: center;
            padding: 35px;
            color: #64748b;
        }

        .encabezados-dias {
            display: grid;
            grid-template-columns: 1fr 1.5fr 1fr 1fr;
            gap: 12px;
            padding: 10px;
            color: #174a78;
            font-size: 12px;
            font-weight: bold;
            background: #edf5fa;
            border-radius: 8px;
        }

        @media(max-width: 750px) {
            .fila-dia {
                grid-template-columns: 1fr 1fr;
            }

            .encabezados-dias {
                display: none;
            }

            .medico-acordeon summary {
                padding: 15px;
            }

            .contenido-horarios {
                padding: 12px;
            }
        }
    </style>

    <div class="horarios-container">

        <div class="horarios-header">
            <h2>Disponibilidad de médicos</h2>

            <p>
                Administra los días y horarios de atención
                de cada profesional del centro médico.
            </p>

            <a href="{{ route('disponibilidades-medicos.create') }}"
               class="btn-nuevo">
                + Registrar horario
            </a>
        </div>

        @if(session('success'))
            <div class="mensaje">
                {{ session('success') }}
            </div>
        @endif

        <div class="tabla-container">

            <h3 style="font-size:20px;font-weight:bold;color:#174a78;margin-bottom:20px;">
                Horarios registrados
            </h3>

            @php
                $gruposMedicos = $disponibilidades->groupBy('medico_id');

                $dias = [
                    1 => 'Lunes',
                    2 => 'Martes',
                    3 => 'Miércoles',
                    4 => 'Jueves',
                    5 => 'Viernes',
                    6 => 'Sábado',
                ];
            @endphp

            @forelse($gruposMedicos as $medicoId => $horarios)

                @php
                    $medico = $horarios->first()->medico;

                    $horariosOrdenados = $horarios->sortBy('dia_semana');

                    $cantidadDias = $horariosOrdenados->count();
                @endphp

                <details class="medico-acordeon">

                    <summary>

                        <div class="medico-info">
                            <strong>
                                {{ $medico->nombre ?? '' }}
                                {{ $medico->apellido ?? '' }}
                            </strong>

                            <span>
                                {{ $medico->especialidad ?? 'Especialidad no disponible' }}
                            </span>
                        </div>

                        <div class="medico-derecha">

                            <span class="cantidad-dias">
                                {{ $cantidadDias }}
                                {{ $cantidadDias === 1 ? 'día disponible' : 'días disponibles' }}
                            </span>

                            <span class="flecha">⌄</span>

                        </div>

                    </summary>

                    <div class="contenido-horarios">

                        <div class="encabezados-dias">
                            <span>DÍA</span>
                            <span>HORARIO</span>
                            <span>DURACIÓN</span>
                            <span>ESTADO Y ACCIONES</span>
                        </div>

                        @foreach($horariosOrdenados as $disponibilidad)

                            <div class="fila-dia">

                                <div class="nombre-dia">
                                    {{ $dias[$disponibilidad->dia_semana] ?? 'No definido' }}
                                </div>

                                <div class="horario-texto">
                                    {{ \Carbon\Carbon::parse($disponibilidad->hora_inicio)->format('h:i A') }}
                                    -
                                    {{ \Carbon\Carbon::parse($disponibilidad->hora_fin)->format('h:i A') }}
                                </div>

                                <div class="duracion-texto">
                                    {{ $disponibilidad->duracion_consulta }} minutos
                                </div>

                                <div>

                                    @if($disponibilidad->activo)
                                        <span class="estado-activo">Activo</span>
                                    @else
                                        <span class="estado-inactivo">Inactivo</span>
                                    @endif

                                    <div class="acciones-dia" style="margin-top:8px;">

                                        <a href="{{ route('disponibilidades-medicos.edit', $disponibilidad->id) }}"
                                           class="accion editar">
                                            Editar
                                        </a>

                                        <a href="{{ route('disponibilidades-medicos.show', $disponibilidad->id) }}"
                                           class="accion ver">
                                            Ver
                                        </a>

                                        <form action="{{ route('disponibilidades-medicos.destroy', $disponibilidad->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Estás seguro de eliminar este horario?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="accion eliminar">
                                                Eliminar
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </details>

            @empty

                <div class="vacio">
                    Todavía no hay horarios registrados.
                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>

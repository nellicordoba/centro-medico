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
            overflow-x: auto;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        .tabla-horarios {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-horarios th {
            background: #edf5fa;
            color: #174a78;
            padding: 14px;
            text-align: left;
        }

        .tabla-horarios td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        .estado-activo {
            color: #15803d;
            background: #dcfce7;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .estado-inactivo {
            color: #b91c1c;
            background: #fee2e2;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .accion {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            margin: 2px;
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

            <table class="tabla-horarios">

                <thead>
                    <tr>
                        <th>Médico</th>
                        <th>Especialidad</th>
                        <th>Día</th>
                        <th>Horario</th>
                        <th>Duración</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($disponibilidades as $disponibilidad)

                        <tr>
                            <td>
                                {{ $disponibilidad->medico->nombre ?? '' }}
                                {{ $disponibilidad->medico->apellido ?? '' }}
                            </td>

                            <td>
                                {{ $disponibilidad->medico->especialidad ?? 'No disponible' }}
                            </td>

                            <td>
                                @php
                                    $dias = [
                                        0 => 'Domingo',
                                        1 => 'Lunes',
                                        2 => 'Martes',
                                        3 => 'Miércoles',
                                        4 => 'Jueves',
                                        5 => 'Viernes',
                                        6 => 'Sábado'
                                    ];
                                @endphp

                                {{ $dias[$disponibilidad->dia_semana] ?? 'No definido' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($disponibilidad->hora_inicio)->format('h:i A') }}
                                -
                                {{ \Carbon\Carbon::parse($disponibilidad->hora_fin)->format('h:i A') }}
                            </td>

                            <td>
                                {{ $disponibilidad->duracion_consulta }} minutos
                            </td>

                            <td>
                                @if($disponibilidad->activo)
                                    <span class="estado-activo">Activo</span>
                                @else
                                    <span class="estado-inactivo">Inactivo</span>
                                @endif
                            </td>

                            <td>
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
                                      style="display:inline;"
                                      onsubmit="return confirm('¿Estás seguro de eliminar este horario?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="accion eliminar">
                                        Eliminar
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="vacio">
                                Todavía no hay horarios registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>
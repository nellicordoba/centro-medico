 <x-app-layout>

    <style>
        .detalle-container {
            max-width: 850px;
            margin: 35px auto;
            padding: 20px;
        }

        .detalle-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 28px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .detalle-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        .detalle-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .dato {
            padding: 16px;
            background: #f1f7fb;
            border-radius: 10px;
        }

        .dato label {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .dato strong {
            color: #174a78;
            font-size: 16px;
        }

        .estado-activo {
            color: #15803d;
            background: #dcfce7;
            padding: 7px 13px;
            border-radius: 20px;
        }

        .estado-inactivo {
            color: #b91c1c;
            background: #fee2e2;
            padding: 7px 13px;
            border-radius: 20px;
        }

        .botones {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-editar {
            background: #174a78;
            color: white;
            padding: 12px 22px;
            border-radius: 9px;
            text-decoration: none;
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
            .detalle-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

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

    <div class="detalle-container">

        <div class="detalle-header">
            <h2 style="font-size:25px;font-weight:bold;">
                Detalle de disponibilidad
            </h2>

            <p style="margin-top:8px;color:#e4f2fa;">
                Información del horario de atención del médico.
            </p>
        </div>

        <div class="detalle-card">

            <div class="detalle-grid">

                <div class="dato">
                    <label>Médico</label>
                    <strong>
                        {{ $disponibilidad->medico->nombre ?? '' }}
                        {{ $disponibilidad->medico->apellido ?? '' }}
                    </strong>
                </div>

                <div class="dato">
                    <label>Especialidad</label>
                    <strong>
                        {{ $disponibilidad->medico->especialidad ?? 'No disponible' }}
                    </strong>
                </div>

                <div class="dato">
                    <label>Día de atención</label>
                    <strong>
                        {{ $dias[$disponibilidad->dia_semana] ?? 'No definido' }}
                    </strong>
                </div>

                <div class="dato">
                    <label>Duración de consulta</label>
                    <strong>
                        {{ $disponibilidad->duracion_consulta }} minutos
                    </strong>
                </div>

                <div class="dato">
                    <label>Hora de inicio</label>
                    <strong>
                        {{ \Carbon\Carbon::parse($disponibilidad->hora_inicio)->format('h:i A') }}
                    </strong>
                </div>

                <div class="dato">
                    <label>Hora de finalización</label>
                    <strong>
                        {{ \Carbon\Carbon::parse($disponibilidad->hora_fin)->format('h:i A') }}
                    </strong>
                </div>

                <div class="dato">
                    <label>Estado</label>

                    @if($disponibilidad->activo)
                        <span class="estado-activo">Activo</span>
                    @else
                        <span class="estado-inactivo">Inactivo</span>
                    @endif
                </div>

                <div class="dato">
                    <label>Fecha de registro</label>
                    <strong>
                        {{ $disponibilidad->created_at?->format('d/m/Y') }}
                    </strong>
                </div>

            </div>

            <div class="botones">

                <a href="{{ route('disponibilidades-medicos.edit', $disponibilidad->id) }}"
                   class="btn-editar">
                    Editar horario
                </a>

                <a href="{{ route('disponibilidades-medicos.index') }}"
                   class="btn-volver">
                    Volver al listado
                </a>

            </div>

        </div>

    </div>

</x-app-layout>

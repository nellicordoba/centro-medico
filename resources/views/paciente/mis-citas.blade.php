
<x-app-layout>

    <style>
        .citas-container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 20px;
        }

        .citas-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .citas-header h2 {
            font-size: 26px;
            font-weight: bold;
        }

        .citas-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .citas-table {
            width: 100%;
            border-collapse: collapse;
        }

        .citas-table th {
            background: #174a78;
            color: white;
            padding: 14px;
            text-align: left;
        }

        .citas-table td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
        }

        .estado {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .confirmada {
            background: #dcfce7;
            color: #166534;
        }

        .cancelada {
            background: #fee2e2;
            color: #991b1b;
        }

        .completada {
            background: #dbeafe;
            color: #1e40af;
        }

        .btn-reagendar {
            background: #2389b8;
            color: white;
            padding: 8px 12px;
            border-radius: 7px;
            display: inline-block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .btn-cancelar {
            background: #dc2626;
            color: white;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-reagendar:hover {
            background: #174a78;
        }

        .btn-cancelar:hover {
            background: #991b1b;
        }

        .btn-solicitar {
            background: #174a78;
            color: white;
            padding: 12px 20px;
            border-radius: 9px;
            display: inline-block;
            margin-top: 20px;
        }

        .mensaje {
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .mensaje-exito {
            background: #dcfce7;
            color: #166534;
        }

        .mensaje-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .sin-citas {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .acciones {
            min-width: 130px;
        }
    </style>

    <div class="citas-container">

        <div class="citas-header">
            <h2>Mis citas médicas</h2>
            <p>Consulta, reagenda o cancela tus citas médicas.</p>
        </div>

        @if(session('success'))
            <div class="mensaje mensaje-exito">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mensaje mensaje-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="citas-card">

            @if($citas->count() > 0)

                <table class="citas-table">

                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Médico</th>
                            <th>Especialidad</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($citas as $cita)

                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }}
                                </td>

                                <td>
                                    {{ $cita->medico->nombre }}
                                    {{ $cita->medico->apellido }}
                                </td>

                                <td>
                                    {{ $cita->medico->especialidad }}
                                </td>

                                <td>
                                    <span class="estado {{ $cita->estado }}">
                                        {{ ucfirst($cita->estado) }}
                                    </span>
                                </td>

                                <td class="acciones">

                                    @if(in_array($cita->estado, ['pendiente', 'confirmada']))

                                        <a href="{{ route('citas.paciente.reagendar', $cita->id) }}"
                                           class="btn-reagendar">
                                            Reagendar
                                        </a>

                                        <form action="{{ route('citas.paciente.cancelar', $cita->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Estás seguro de que deseas cancelar esta cita?');">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn-cancelar">
                                                Cancelar
                                            </button>

                                        </form>

                                    @else

                                        <span style="color:#64748b; font-size:13px;">
                                            Sin acciones
                                        </span>

                                    @endif

                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="sin-citas">
                    <h3>No tienes citas registradas.</h3>
                    <p>Cuando solicites una cita médica aparecerá aquí.</p>
                </div>

            @endif

            <a href="{{ route('citas.paciente.solicitar') }}" class="btn-solicitar">
                Solicitar nueva cita
            </a>

        </div>

    </div>

</x-app-layout>

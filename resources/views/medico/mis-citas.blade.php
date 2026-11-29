
<x-app-layout>

    <style>
        .medico-container {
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
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        .table-container {
            overflow-x: auto;
        }

        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        .appointments-table th {
            background: #edf5fb;
            color: #174a78;
            padding: 14px;
            text-align: left;
            font-size: 13px;
        }

        .appointments-table td {
            padding: 15px 14px;
            border-bottom: 1px solid #e8edf2;
            color: #465569;
            font-size: 14px;
        }

        .appointments-table tr:hover {
            background: #f8fbfd;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pendiente {
            background: #fff3cd;
            color: #856404;
        }

        .confirmada {
            background: #d1ecf1;
            color: #0c5460;
        }

        .cancelada {
            background: #f8d7da;
            color: #721c24;
        }

        .completada {
            background: #d4edda;
            color: #155724;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #718096;
        }

        .empty-state .icon {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .back-button {
            display: inline-block;
            margin-top: 20px;
            background: #174a78;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

        .back-button:hover {
            background: #2389b8;
        }

        .consult-button {
            display: inline-block;
            background: #087b57;
            color: white;
            padding: 8px 12px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .consult-button:hover {
            background: #066647;
        }

        .registered-label {
            color: #087b57;
            font-size: 12px;
            font-weight: bold;
        }

        .alert-success {
            background: #e5f7f1;
            color: #087b57;
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 18px;
        }
    </style>

    <div class="medico-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="welcome-box">
                <h1>Mis citas médicas</h1>

                <p>
                    Bienvenido, Dr. {{ $medico->nombre }}
                    {{ $medico->apellido }}.
                </p>

                <p>
                    Aquí puedes consultar las citas que tienes asignadas.
                </p>
            </div>

            <div class="content-card">

                @if(session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Agenda de citas
                </h2>

                @if($citas->count() > 0)

                    <div class="table-container">

                        <table class="appointments-table">

                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Identificación</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Motivo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($citas as $cita)

                                    <tr>

                                        <td>
                                            {{ $cita->paciente->nombre ?? 'Sin paciente' }}
                                            {{ $cita->paciente->apellido ?? '' }}
                                        </td>

                                        <td>
                                            {{ $cita->paciente->identificacion ?? 'No disponible' }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }}
                                        </td>

                                        <td>
                                            {{ $cita->motivo ?: 'No especificado' }}
                                        </td>

                                        <td>
                                            <span class="status {{ $cita->estado }}">
                                                {{ ucfirst($cita->estado) }}
                                            </span>
                                        </td>

                                        <td>

                                            @if($cita->historialMedico)

                                                <span class="registered-label">
                                                    Consulta registrada
                                                </span>

                                            @elseif($cita->estado === 'confirmada')

                                                <a href="{{ route('consultas.create', $cita->id) }}"
                                                   class="consult-button">
                                                    Registrar consulta
                                                </a>

                                            @else

                                                <span class="text-gray-400 text-xs">
                                                    No disponible
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="empty-state">

                        <div class="icon">📅</div>

                        <h3 class="text-lg font-bold text-gray-700">
                            No tienes citas asignadas
                        </h3>

                        <p class="mt-2">
                            Cuando tengas citas asignadas, aparecerán aquí.
                        </p>

                    </div>

                @endif

                <a href="{{ route('dashboard.medico') }}"
                   class="back-button">
                    Volver al panel
                </a>

            </div>

        </div>
    </div>

</x-app-layout>

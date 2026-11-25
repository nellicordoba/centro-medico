<x-app-layout>

    <style>
        .pacientes-container {
            padding: 30px 0;
        }

        .welcome-box {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: #ffffff;
            padding: 35px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 5px 18px rgba(23, 74, 120, 0.15);
        }

        .welcome-box h1 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome-box p {
            color: #e3f2fd;
            font-size: 15px;
        }

        .pacientes-subtitle {
            font-size: 21px;
            font-weight: 800;
            color: #174a78;
            margin-bottom: 20px;
        }

        .pacientes-card {
            background: #ffffff;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e8edf3;
            margin-bottom: 25px;
        }

        .pacientes-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .pacientes-info p {
            color: #718096;
            font-size: 14px;
        }

        .pacientes-info strong {
            color: #174a78;
            font-size: 22px;
            font-weight: 800;
        }

        .pacientes-table-container {
            width: 100%;
            overflow-x: auto;
        }

        .pacientes-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pacientes-table thead {
            background: #eaf4fb;
        }

        .pacientes-table th {
            color: #174a78;
            font-size: 13px;
            font-weight: 800;
            padding: 15px;
            text-align: left;
            white-space: nowrap;
        }

        .pacientes-table td {
            padding: 15px;
            font-size: 14px;
            color: #263445;
            border-bottom: 1px solid #e8edf3;
        }

        .pacientes-table tbody tr:hover {
            background: #f8fbfd;
        }

        .paciente-nombre {
            font-weight: 700;
            color: #174a78;
        }

        .pacientes-button {
            display: inline-block;
            background: #174a78;
            color: #ffffff;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .pacientes-button:hover {
            background: #2389b8;
            transform: translateY(-2px);
        }

        .pacientes-button-secondary {
            background: #eaf4fb;
            color: #174a78;
        }

        .pacientes-button-secondary:hover {
            background: #d7eaf7;
            color: #174a78;
        }

        .empty-pacientes {
            text-align: center;
            padding: 45px 20px;
            color: #718096;
        }

        .empty-pacientes div {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty-pacientes h3 {
            color: #174a78;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        @media (max-width: 640px) {
            .welcome-box {
                padding: 25px;
            }

            .welcome-box h1 {
                font-size: 23px;
            }

            .pacientes-info {
                align-items: flex-start;
            }
        }
    </style>

    <div class="pacientes-container">
        <div class="max-w-7xl mx-auto px-6">

            {{-- ENCABEZADO --}}
            <div class="welcome-box">
                <h1>Directorio de pacientes</h1>
                <p>
                    Consulta la información de los pacientes registrados
                    en el centro médico y gestiona sus datos de registro.
                </p>
            </div>

            {{-- TÍTULO --}}
            <h2 class="pacientes-subtitle">
                Pacientes registrados
            </h2>

            <div class="pacientes-card">

                <div class="pacientes-info">

                    <div>
                        <p>Total de pacientes registrados</p>
                        <strong>{{ $pacientes->count() }}</strong>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <a href="{{ route('dashboard.recepcionista') }}"
                           class="pacientes-button pacientes-button-secondary">
                            ← Volver al panel
                        </a>

                        <a href="{{ route('recepcionista.pacientes.create') }}"
                           class="pacientes-button">
                            + Registrar paciente
                        </a>

                    </div>

                </div>

                {{-- TABLA DE PACIENTES --}}
                <div class="pacientes-table-container">

                    <table class="pacientes-table">

                        <thead>
                            <tr>
                                <th>Nombre completo</th>
                                <th>Identificación</th>
                                <th>Correo electrónico</th>
                                <th>Teléfono</th>
                                <th>Fecha de nacimiento</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pacientes as $paciente)

                                <tr>
                                    <td class="paciente-nombre">
                                        {{ $paciente->nombre }}
                                        {{ $paciente->apellido }}
                                    </td>

                                    <td>
                                        {{ $paciente->identificacion }}
                                    </td>

                                    <td>
                                        {{ $paciente->email }}
                                    </td>

                                    <td>
                                        {{ $paciente->telefono ?? 'No registrado' }}
                                    </td>

                                    <td>
                                        {{ $paciente->fecha_nacimiento
                                            ? \Carbon\Carbon::parse($paciente->fecha_nacimiento)->format('d/m/Y')
                                            : 'No registrada' }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5">
                                        <div class="empty-pacientes">
                                            <div>👥</div>
                                            <h3>No hay pacientes registrados</h3>
                                            <p>
                                                Cuando registres pacientes,
                                                aparecerán en este directorio.
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>

<x-app-layout>
    <style>
        .dashboard-container {
            padding: 30px 0;
        }

        .welcome-box {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: #ffffff;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px rgba(23, 74, 120, 0.15);
        }

        .content-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .table-container {
            overflow-x: auto;
        }

        .patients-table {
            width: 100%;
            border-collapse: collapse;
        }

        .patients-table th {
            background: #edf5fa;
            color: #174a78;
            padding: 14px;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        .patients-table td {
            padding: 14px;
            border-bottom: 1px solid #e8eef2;
            color: #475569;
            font-size: 14px;
        }

        .patients-table tr:hover {
            background: #f8fbfd;
        }

        .btn-primary {
            display: inline-block;
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }
    </style>

    <div class="dashboard-container max-w-7xl mx-auto px-6">

        <div class="welcome-box">
            <h1 class="text-2xl font-bold">Pacientes registrados</h1>
            <p class="mt-2">
                Consulta y revisa los pacientes registrados en el centro médico.
            </p>
        </div>

        <div class="content-box">

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold" style="color:#174a78;">
                        Listado de pacientes
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Total de pacientes: {{ $pacientes->count() }}
                    </p>
                </div>

                <a href="{{ route('recepcionista.pacientes.create') }}"
                   class="btn-primary">
                    + Registrar paciente
                </a>
            </div>

            <div class="table-container">
                <table class="patients-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Identificación</th>
                            <th>Correo electrónico</th>
                            <th>Teléfono</th>
                            <th>Fecha de nacimiento</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pacientes as $paciente)
                            <tr>
                                <td>{{ $paciente->id }}</td>
                                <td>{{ $paciente->nombre }}</td>
                                <td>{{ $paciente->apellido }}</td>
                                <td>{{ $paciente->identificacion }}</td>
                                <td>{{ $paciente->email }}</td>
                                <td>{{ $paciente->telefono ?? 'No registrado' }}</td>
                                <td>
                                    {{ $paciente->fecha_nacimiento
                                        ? \Carbon\Carbon::parse($paciente->fecha_nacimiento)->format('d/m/Y')
                                        : 'No registrada' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-message">
                                    No hay pacientes registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
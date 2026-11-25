
<x-app-layout>

    <style>
        .patients-page {
            width: 100%;
        }

        .patients-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .patients-heading h1 {
            color: #174a78;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .patients-heading p {
            color: #718096;
            font-size: 15px;
        }

        .register-button {
            display: inline-block;
            background: #15966b;
            color: white;
            padding: 13px 22px;
            border-radius: 9px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .register-button:hover {
            background: #107c58;
        }

        .patients-table-card {
            width: 100%;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            overflow: hidden;
        }

        .patients-table-title {
            padding: 20px;
            border-bottom: 1px solid #e5eaf0;
            color: #174a78;
            font-size: 18px;
            font-weight: 700;
        }

        .patients-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .patients-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 750px;
        }

        .patients-table th {
            background: #edf3f8;
            color: #42566b;
            padding: 15px;
            font-size: 14px;
        }

        .patients-table td {
            padding: 15px;
            border-bottom: 1px solid #edf0f4;
            color: #35465a;
            font-size: 14px;
        }

        .patients-table tr:hover {
            background: #f8fafc;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .edit-button,
        .delete-button {
            display: inline-block;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .edit-button {
            background: #eab308;
        }

        .delete-button {
            background: #dc2626;
        }

        .success-message {
            background: #d1fae5;
            color: #065f46;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .patients-heading h1 {
                font-size: 23px;
            }
        }
    </style>

    <div class="patients-page">

        <div class="patients-heading">
            <div>
                <h1>Gestión de pacientes</h1>
                <p>Administra la información de los pacientes del centro médico.</p>
            </div>

            <a href="{{ route('pacientes.create') }}" class="register-button">
                + Registrar paciente
            </a>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="patients-table-card">

            <div class="patients-table-title">
                Pacientes registrados
            </div>

            <div class="patients-table-wrapper">
                <table class="patients-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre completo</th>
                            <th>Identificación</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pacientes as $paciente)
                            <tr>
                                <td>{{ $paciente->id }}</td>

                                <td>
                                    {{ $paciente->nombre }} {{ $paciente->apellido }}
                                </td>

                                <td>{{ $paciente->identificacion }}</td>

                                <td>{{ $paciente->email }}</td>

                                <td>
                                    {{ $paciente->telefono ?? 'No registrado' }}
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="{{ route('pacientes.edit', $paciente->id) }}"
                                           class="edit-button">
                                            Editar
                                        </a>

                                        <form action="{{ route('pacientes.destroy', $paciente->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Deseas eliminar este paciente?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-button">
                                                Eliminar
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:30px;">
                                    No hay pacientes registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

    </div>

</x-app-layout>


<x-app-layout>

    <style>
        .medicos-container {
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

        .medicos-subtitle {
            font-size: 21px;
            font-weight: 800;
            color: #174a78;
            margin-bottom: 20px;
        }

        .medicos-card {
            background: #ffffff;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e8edf3;
            margin-bottom: 30px;
        }

        .medicos-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .medicos-info p {
            font-size: 14px;
            color: #718096;
        }

        .medicos-info strong {
            color: #174a78;
            font-size: 20px;
            font-weight: 800;
        }

        .medicos-table {
            width: 100%;
            border-collapse: collapse;
        }

        .medicos-table thead {
            background: #eaf4fb;
        }

        .medicos-table th {
            color: #174a78;
            font-size: 13px;
            font-weight: 800;
            padding: 16px;
            text-align: left;
        }

        .medicos-table td {
            padding: 16px;
            font-size: 14px;
            color: #263445;
            border-bottom: 1px solid #e8edf3;
        }

        .medicos-table tbody tr:hover {
            background: #f5faff;
        }

        .especialidad-label {
            display: inline-block;
            color: #087b57;
            background: #e5f7f1;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .medicos-button {
            display: inline-block;
            background: #174a78;
            color: #ffffff;
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .medicos-button:hover {
            background: #2389b8;
        }

        .empty-medicos {
            text-align: center;
            padding: 45px 20px;
        }

        .empty-medicos .icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty-medicos h3 {
            color: #174a78;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .empty-medicos p {
            color: #718096;
            font-size: 14px;
        }

        @media (max-width: 640px) {
            .welcome-box {
                padding: 25px;
            }

            .welcome-box h1 {
                font-size: 23px;
            }
        }
    </style>

    <div class="medicos-container">
        <div class="max-w-7xl mx-auto px-6">

            {{-- ENCABEZADO --}}
            <div class="welcome-box">
                <h1>Directorio de médicos</h1>
                <p>
                    Consulta los médicos registrados, sus especialidades
                    y sus datos de contacto.
                </p>
            </div>

            {{-- INFORMACIÓN --}}
            <h2 class="medicos-subtitle">
                Médicos del centro médico
            </h2>

            <div class="medicos-card">

                <div class="medicos-info">

                    <div>
                        <p>Total de médicos registrados</p>
                        <strong>{{ $medicos->count() }}</strong>
                    </div>

                    <a href="{{ route('dashboard.recepcionista') }}"
                       class="medicos-button">
                        ← Volver al panel
                    </a>

                </div>

                @if ($medicos->count() > 0)

                    <div class="overflow-x-auto">

                        <table class="medicos-table">

                            <thead>
                                <tr>
                                    <th>Nombre completo</th>
                                    <th>Identificación</th>
                                    <th>Especialidad</th>
                                    <th>Correo electrónico</th>
                                    <th>Teléfono</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($medicos as $medico)

                                    <tr>

                                        <td>
                                            <strong style="color:#174a78;">
                                                {{ $medico->nombre }}
                                                {{ $medico->apellido }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $medico->identificacion }}
                                        </td>

                                        <td>
                                            <span class="especialidad-label">
                                                {{ $medico->especialidad }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $medico->email }}
                                        </td>

                                        <td>
                                            {{ $medico->telefono ?? 'No registrado' }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="empty-medicos">

                        <div class="icon">🩺</div>

                        <h3>No hay médicos registrados</h3>

                        <p>
                            Cuando se registren médicos aparecerán
                            en este directorio.
                        </p>

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>
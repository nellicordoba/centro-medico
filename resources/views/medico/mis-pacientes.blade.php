
<x-app-layout>

    <style>
        .pacientes-container {
            padding: 10px 0;
        }

        .welcome-box {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 28px 32px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(23, 74, 120, .15);
        }

        .welcome-box h2 {
            margin: 0 0 8px;
            font-size: 25px;
            font-weight: 700;
        }

        .welcome-box p {
            margin: 0;
            color: #e5f2fc;
            font-size: 14px;
        }

        .pacientes-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .card-header h3 {
            margin: 0;
            color: #174a78;
            font-size: 19px;
            font-weight: 700;
        }

        .total-pacientes {
            background: #e5f7f1;
            color: #087b57;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        .tabla-pacientes {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .tabla-pacientes thead {
            background: #f3f6fb;
        }

        .tabla-pacientes th {
            color: #52647a;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 15px 12px;
            text-align: left;
        }

        .tabla-pacientes td {
            padding: 16px 12px;
            border-bottom: 1px solid #edf1f6;
            color: #40516a;
            font-size: 14px;
        }

        .tabla-pacientes tbody tr:hover {
            background: #f8fbff;
        }

        .paciente-nombre {
            color: #174a78;
            font-weight: 700;
        }

        .sin-pacientes {
            text-align: center;
            padding: 45px 20px;
            color: #718096;
        }

        .sin-pacientes .icono {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .sin-pacientes h4 {
            color: #174a78;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .volver-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 22px;
            background: #174a78;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .volver-btn:hover {
            background: #2389b8;
        }

        @media (max-width: 600px) {
            .welcome-box {
                padding: 22px;
            }

            .welcome-box h2 {
                font-size: 21px;
            }

            .pacientes-card {
                padding: 17px;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="pacientes-container">

        {{-- BIENVENIDA --}}
        <div class="welcome-box">
            <h2>Mis pacientes</h2>
            <p>
                Consulta la información de los pacientes que tienen citas asignadas contigo.
            </p>
        </div>

        {{-- LISTADO --}}
        <div class="pacientes-card">

            <div class="card-header">
                <h3>Listado de pacientes</h3>

                <span class="total-pacientes">
                    {{ $pacientes->count() }}
                    {{ $pacientes->count() === 1 ? 'paciente' : 'pacientes' }}
                </span>
            </div>

            @if($pacientes->count() > 0)

                <div class="tabla-contenedor">
                    <table class="tabla-pacientes">

                        <thead>
                            <tr>
                                <th>Nombre completo</th>
                                <th>Identificación</th>
                                <th>Correo electrónico</th>
                                <th>Teléfono</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pacientes as $paciente)
                                <tr>
                                    <td>
                                        <span class="paciente-nombre">
                                            {{ $paciente->nombre }}
                                            {{ $paciente->apellido }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $paciente->identificacion }}
                                    </td>

                                    <td>
                                        {{ $paciente->email ?? 'No registrado' }}
                                    </td>

                                    <td>
                                        {{ $paciente->telefono ?? 'No registrado' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="sin-pacientes">
                    <div class="icono">♙</div>

                    <h4>Aún no tienes pacientes asignados</h4>

                    <p>
                        Cuando tengas citas registradas, tus pacientes aparecerán en este listado.
                    </p>
                </div>

            @endif

        </div>

        <a href="{{ route('dashboard.medico') }}" class="volver-btn">
            ← Volver al inicio
        </a>

    </div>

</x-app-layout>

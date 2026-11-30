<x-app-layout>

    <style>
        .historial-container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        .historial-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .historial-card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .historial-card h3 {
            color: #174a78;
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .dato {
            margin-bottom: 12px;
            color: #374151;
        }

        .dato strong {
            color: #174a78;
        }

        .fecha {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .empty-message {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
        }

        .btn-volver {
            display: inline-block;
            background: #17649a;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 15px;
        }

        /* BOTÓN DESCARGAR PDF */
        .btn-descargar {
            display: inline-block;
            background: #087b57;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
            margin-right: 10px;
            transition: 0.3s;
        }

        .btn-descargar:hover {
            background: #066447;
            color: white;
        }

        .historial-acciones {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }
    </style>

    <div class="historial-container">

        <div class="historial-header">
            <h2 style="font-size: 25px; font-weight: bold;">
                Mi historial médico
            </h2>

            <p style="margin-top: 8px;">
                Consulta tus atenciones médicas, diagnósticos y tratamientos.
            </p>
        </div>

        {{-- BOTÓN DE DESCARGA --}}
        @if ($historiales->isNotEmpty())
            <a href="{{ route('historial.descargar') }}" class="btn-descargar">
                📥 Descargar historial médico PDF
            </a>
        @endif

        @forelse ($historiales as $historial)

            <div class="historial-card">

                <span class="fecha">
                    {{ \Carbon\Carbon::parse($historial->fecha_atencion)->format('d/m/Y') }}
                </span>

                <h3>
                    Atención médica
                </h3>

                <div class="dato">
                    <strong>Médico:</strong>

                    @if ($historial->medico)
                        Dr. {{ $historial->medico->nombre }}
                        {{ $historial->medico->apellido }}
                    @else
                        No asignado
                    @endif
                </div>

                <div class="dato">
                    <strong>Especialidad:</strong>
                    {{ $historial->medico->especialidad ?? 'No especificada' }}
                </div>

                <div class="dato">
                    <strong>Diagnóstico:</strong>
                    {{ $historial->diagnostico }}
                </div>

                <div class="dato">
                    <strong>Tratamiento:</strong>
                    {{ $historial->tratamiento ?: 'Sin tratamiento registrado' }}
                </div>

                <div class="dato">
                    <strong>Observaciones:</strong>
                    {{ $historial->observaciones ?: 'Sin observaciones' }}
                </div>

            </div>

        @empty

            <div class="historial-card empty-message">

                <h3 style="font-size: 20px; font-weight: bold;">
                    Todavía no tienes registros médicos
                </h3>

                <p style="margin-top: 10px;">
                    Cuando un médico registre una atención, aparecerá aquí.
                </p>

            </div>

        @endforelse

        <a href="{{ route('dashboard.paciente') }}" class="btn-volver">
            Volver al panel
        </a>

    </div>

</x-app-layout>

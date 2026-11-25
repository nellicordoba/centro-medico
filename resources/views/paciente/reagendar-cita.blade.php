<x-app-layout>

    <style>
        .reagendar-container {
            max-width: 850px;
            margin: 35px auto;
            padding: 20px;
        }

        .reagendar-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .reagendar-header h2 {
            font-size: 26px;
            font-weight: bold;
        }

        .reagendar-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .reagendar-card label {
            display: block;
            font-weight: 600;
            color: #174a78;
            margin-bottom: 8px;
        }

        .reagendar-card input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .info-medico {
            background: #eff6ff;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 25px;
            color: #174a78;
        }

        .btn-guardar {
            background: #174a78;
            color: white;
            padding: 12px 22px;
            border-radius: 9px;
            font-weight: bold;
        }

        .btn-guardar:hover {
            background: #2389b8;
        }

        .btn-volver {
            display: inline-block;
            margin-left: 10px;
            color: #174a78;
            font-weight: 600;
        }

        .error-message {
            color: #dc2626;
            font-size: 14px;
            margin-top: -15px;
            margin-bottom: 15px;
        }
    </style>

    <div class="reagendar-container">

        <div class="reagendar-header">
            <h2>Reagendar cita médica</h2>
            <p>Selecciona una nueva fecha y hora para tu atención médica.</p>
        </div>

        <div class="reagendar-card">

            <div class="info-medico">
                <p><strong>Médico:</strong>
                    {{ $cita->medico->nombre }} {{ $cita->medico->apellido }}
                </p>

                <p><strong>Especialidad:</strong>
                    {{ $cita->medico->especialidad }}
                </p>
            </div>

            @if ($errors->any())
                <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:9px; margin-bottom:20px;">
                    <strong>No fue posible reagendar la cita:</strong>
                    <ul style="margin-top:8px; padding-left:20px; list-style:disc;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('citas.paciente.actualizar', $cita->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label for="fecha">Nueva fecha</label>
                <input
                    type="date"
                    id="fecha"
                    name="fecha"
                    min="{{ date('Y-m-d') }}"
                    value="{{ old('fecha', $cita->fecha) }}"
                    required
                >

                <label for="hora">Nueva hora</label>
                <input
                    type="time"
                    id="hora"
                    name="hora"
                    value="{{ old('hora', \Carbon\Carbon::parse($cita->hora)->format('H:i')) }}"
                    required
                >

                <button type="submit" class="btn-guardar">
                    Guardar cambios
                </button>

                <a href="{{ route('citas.paciente') }}" class="btn-volver">
                    Volver a mis citas
                </a>

            </form>

        </div>
    </div>

</x-app-layout>

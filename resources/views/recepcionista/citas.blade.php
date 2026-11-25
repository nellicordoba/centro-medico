
<x-app-layout>

    <style>
        .recepcion-container {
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

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
            border-left: 5px solid #2389b8;
        }

        .stat-card h3 {
            color: #718096;
            font-size: 13px;
            font-weight: 600;
        }

        .stat-card p {
            color: #174a78;
            font-size: 27px;
            font-weight: bold;
            margin-top: 5px;
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 15px;
            margin-bottom: 22px;
            padding: 18px;
            background: #f5f9fc;
            border: 1px solid #e2edf5;
            border-radius: 12px;
        }

        .filter-group label {
            display: block;
            color: #174a78;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e0;
            border-radius: 8px;
            background: white;
            color: #465569;
            font-size: 13px;
            outline: none;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35,137,184,.12);
        }

        .btn-limpiar {
            align-self: end;
            background: #174a78;
            color: white;
            border: none;
            padding: 11px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-limpiar:hover {
            background: #2389b8;
        }

        .results-info {
            color: #718096;
            font-size: 13px;
            margin-bottom: 14px;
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
            padding: 14px;
            border-bottom: 1px solid #e8edf2;
            color: #465569;
            font-size: 13px;
        }

        .appointments-table tr:hover {
            background: #f8fbfd;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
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

        .btn {
            display: inline-block;
            padding: 8px 12px;
            border: none;
            border-radius: 7px;
            color: white;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            margin: 2px;
        }

        .btn-confirmar {
            background: #16834a;
        }

        .btn-confirmar:hover {
            background: #116538;
        }

        .btn-cancelar {
            background: #c0392b;
        }

        .btn-cancelar:hover {
            background: #962d22;
        }

        .sin-acciones {
            color: #718096;
            font-size: 12px;
        }

        .alerta {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alerta-success {
            background: #d4edda;
            color: #155724;
        }

        .alerta-error {
            background: #f8d7da;
            color: #721c24;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #718096;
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

        @media(max-width: 600px) {
            .welcome-box {
                padding: 22px;
            }

            .welcome-box h1 {
                font-size: 22px;
            }

            .content-card {
                padding: 16px;
            }
        }
    </style>

    <div class="recepcion-container">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="welcome-box">
                <h1>Gestión de citas médicas</h1>
                <p>Bienvenido, {{ Auth::user()->name }}.</p>
                <p>Desde aquí puedes revisar y gestionar las solicitudes de los pacientes.</p>
            </div>

            {{-- MENSAJES --}}
            @if(session('success'))
                <div class="alerta alerta-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alerta alerta-error">
                    {{ session('error') }}
                </div>
            @endif

            {{-- RESUMEN --}}
            <div class="stats">

                <div class="stat-card">
                    <h3>Total de citas</h3>
                    <p>{{ $citas->count() }}</p>
                </div>

                <div class="stat-card">
                    <h3>Pendientes</h3>
                    <p>{{ $citas->where('estado', 'pendiente')->count() }}</p>
                </div>

                <div class="stat-card">
                    <h3>Confirmadas</h3>
                    <p>{{ $citas->where('estado', 'confirmada')->count() }}</p>
                </div>

                <div class="stat-card">
                    <h3>Canceladas</h3>
                    <p>{{ $citas->where('estado', 'cancelada')->count() }}</p>
                </div>

                <div class="stat-card">
                    <h3>Completadas</h3>
                    <p>{{ $citas->where('estado', 'completada')->count() }}</p>
                </div>

            </div>

            <div class="content-card">

                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Solicitudes de citas
                </h2>

                {{-- FILTROS --}}
                <div class="filters">

                    <div class="filter-group">
                        <label for="buscarPaciente">Buscar paciente</label>
                        <input
                            type="text"
                            id="buscarPaciente"
                            placeholder="Nombre o identificación..."
                        >
                    </div>

                    <div class="filter-group">
                        <label for="filtrarEstado">Filtrar por estado</label>
                        <select id="filtrarEstado">
                            <option value="">Todos los estados</option>
                            <option value="pendiente">Pendientes</option>
                            <option value="confirmada">Confirmadas</option>
                            <option value="cancelada">Canceladas</option>
                            <option value="completada">Completadas</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="filtrarFecha">Consultar por fecha</label>
                        <input type="date" id="filtrarFecha">
                    </div>

                    <button type="button" class="btn-limpiar" id="limpiarFiltros">
                        Limpiar filtros
                    </button>

                </div>

                @if($citas->count() > 0)

                    <p class="results-info" id="contadorResultados">
                        Mostrando {{ $citas->count() }} citas.
                    </p>

                    <div class="table-container">
                        <table class="appointments-table">

                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Identificación</th>
                                    <th>Médico</th>
                                    <th>Especialidad</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody id="tablaCitas">

                                @foreach($citas as $cita)

                                    @php
                                        $nombrePaciente = trim(
                                            ($cita->paciente->nombre ?? '') . ' ' .
                                            ($cita->paciente->apellido ?? '')
                                        );

                                        $identificacion = $cita->paciente->identificacion ?? '';

                                        $nombreMedico = trim(
                                            ($cita->medico->nombre ?? '') . ' ' .
                                            ($cita->medico->apellido ?? '')
                                        );

                                        $especialidad = $cita->medico->especialidad ?? 'No disponible';
                                    @endphp

                                    <tr
                                        class="fila-cita"
                                        data-paciente="{{ strtolower($nombrePaciente) }}"
                                        data-identificacion="{{ strtolower($identificacion) }}"
                                        data-estado="{{ $cita->estado }}"
                                        data-fecha="{{ $cita->fecha }}"
                                    >

                                        <td>
                                            {{ $nombrePaciente ?: 'Sin paciente' }}
                                        </td>

                                        <td>
                                            {{ $identificacion ?: 'No disponible' }}
                                        </td>

                                        <td>
                                            Dr. {{ $nombreMedico ?: 'Sin médico' }}
                                        </td>

                                        <td>
                                            {{ $especialidad }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }}
                                        </td>

                                        <td>
                                            <span class="status {{ $cita->estado }}">
                                                {{ ucfirst($cita->estado) }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($cita->estado === 'pendiente')

                                                <form action="{{ route('recepcionista.citas.confirmar', $cita->id) }}"
                                                      method="POST"
                                                      style="display:inline;"
                                                      onsubmit="return confirm('¿Deseas confirmar esta cita?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-confirmar">
                                                        Confirmar
                                                    </button>
                                                </form>

                                                <form action="{{ route('recepcionista.citas.cancelar', $cita->id) }}"
                                                      method="POST"
                                                      style="display:inline;"
                                                      onsubmit="return confirm('¿Deseas cancelar esta solicitud?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-cancelar">
                                                        Cancelar
                                                    </button>
                                                </form>

                                            @elseif($cita->estado === 'confirmada')

                                                <form action="{{ route('recepcionista.citas.cancelar', $cita->id) }}"
                                                      method="POST"
                                                      style="display:inline;"
                                                      onsubmit="return confirm('¿Deseas cancelar esta cita confirmada?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="btn btn-cancelar">
                                                        Cancelar
                                                    </button>
                                                </form>

                                            @else

                                                <span class="sin-acciones">
                                                    Sin acciones disponibles
                                                </span>

                                            @endif
                                        </td>

                                    </tr>

                                @endforeach

                                <tr id="sinResultados" style="display:none;">
                                    <td colspan="8" class="empty-state">
                                        No se encontraron citas con los filtros seleccionados.
                                    </td>
                                </tr>

                            </tbody>

                        </table>
                    </div>

                @else

                    <div class="empty-state">
                        <div style="font-size:45px;">📅</div>

                        <h3 class="text-lg font-bold text-gray-700 mt-3">
                            No hay solicitudes de citas
                        </h3>

                        <p class="mt-2">
                            Cuando los pacientes soliciten citas, aparecerán aquí.
                        </p>
                    </div>

                @endif

                <a href="{{ route('dashboard.recepcionista') }}" class="back-button">
                    Volver al panel
                </a>

            </div>
        </div>
    </div>

    {{-- FUNCIONAMIENTO DE LOS FILTROS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const buscarPaciente = document.getElementById('buscarPaciente');
            const filtrarEstado = document.getElementById('filtrarEstado');
            const filtrarFecha = document.getElementById('filtrarFecha');
            const limpiarFiltros = document.getElementById('limpiarFiltros');

            const filas = document.querySelectorAll('.fila-cita');
            const sinResultados = document.getElementById('sinResultados');
            const contadorResultados = document.getElementById('contadorResultados');

            function aplicarFiltros() {

                const texto = buscarPaciente.value.trim().toLowerCase();
                const estado = filtrarEstado.value;
                const fecha = filtrarFecha.value;

                let visibles = 0;

                filas.forEach(function (fila) {

                    const paciente = fila.dataset.paciente;
                    const identificacion = fila.dataset.identificacion;
                    const estadoCita = fila.dataset.estado;
                    const fechaCita = fila.dataset.fecha;

                    const coincideBusqueda =
                        paciente.includes(texto) ||
                        identificacion.includes(texto);

                    const coincideEstado =
                        estado === '' || estadoCita === estado;

                    const coincideFecha =
                        fecha === '' || fechaCita === fecha;

                    if (coincideBusqueda && coincideEstado && coincideFecha) {
                        fila.style.display = '';
                        visibles++;
                    } else {
                        fila.style.display = 'none';
                    }

                });

                if (sinResultados) {
                    sinResultados.style.display = visibles === 0 ? '' : 'none';
                }

                if (contadorResultados) {
                    contadorResultados.textContent =
                        'Mostrando ' + visibles + ' de ' + filas.length + ' citas.';
                }
            }

            buscarPaciente.addEventListener('input', aplicarFiltros);
            filtrarEstado.addEventListener('change', aplicarFiltros);
            filtrarFecha.addEventListener('change', aplicarFiltros);

            limpiarFiltros.addEventListener('click', function () {
                buscarPaciente.value = '';
                filtrarEstado.value = '';
                filtrarFecha.value = '';

                aplicarFiltros();
            });

        });
    </script>

</x-app-layout>

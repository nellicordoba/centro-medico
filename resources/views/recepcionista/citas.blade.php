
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .welcome-box h1 {
            font-size: 27px;
            font-weight: bold;
        }

        .btn-registrar {
            background: white;
            color: #174a78;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-registrar:hover {
            background: #e8f4fb;
            transform: translateY(-2px);
        }

        /* ESTADÍSTICAS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            padding: 19px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            border-left: 4px solid #2389b8;
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 11px;
            background: #edf5fb;
            color: #174a78;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .stat-number {
            font-size: 25px;
            font-weight: bold;
            color: #174a78;
            line-height: 1.2;
        }

        .stat-label {
            color: #6b7280;
            font-size: 12px;
            margin-top: 4px;
            white-space: nowrap;
        }

        .content-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        /* FILTROS */
        .filters-container {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            align-items: end;
            gap: 15px;
            padding: 18px;
            background: #f8fafc;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            margin: 22px 0;
        }

        .filter-group {
            min-width: 0;
        }

        .filter-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #465569;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            height: 42px;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            color: #465569;
            background: white;
            outline: none;
        }

        .form-control:focus {
            border-color: #2389b8;
            box-shadow: 0 0 0 3px rgba(35,137,184,.10);
        }

        .btn-limpiar {
            height: 42px;
            padding: 0 15px;
            border: 1px solid #2389b8;
            border-radius: 8px;
            color: #174a78;
            background: white;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-limpiar:hover {
            background: #edf5fb;
        }

        /* BOTONES DE ACCIÓN */
        .btn-confirmar {
            background: #e5f7f1;
            color: #087b57;
            padding: 7px 11px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-cancelar {
            background: #fee2e2;
            color: #b91c1c;
            padding: 7px 11px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .estado {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .pendiente { background: #fef3c7; color: #92400e; }
        .confirmada { background: #e5f7f1; color: #087b57; }
        .cancelada { background: #fee2e2; color: #b91c1c; }
        .completada { background: #dbeafe; color: #1e40af; }

        /* TABLA */
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
        }

        .table-citas {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .table-citas th {
            background: #f3f6fa;
            color: #174a78;
            padding: 13px;
            text-align: left;
            font-size: 12px;
            white-space: nowrap;
        }

        .table-citas td {
            padding: 13px;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
            color: #4b5563;
        }

        .table-citas tr:hover {
            background: #f9fbfd;
        }

        .acciones {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: nowrap;
        }

        .volver-link {
            color: #174a78;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .volver-link:hover {
            color: #2389b8;
        }

        @media(max-width: 1050px) {
            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .filters-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 650px) {
            .recepcion-container {
                padding: 20px 0;
            }

            .welcome-box {
                padding: 22px;
            }

            .welcome-box h1 {
                font-size: 22px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 13px;
                gap: 9px;
            }

            .stat-icon {
                width: 36px;
                height: 36px;
                min-width: 36px;
                font-size: 17px;
            }

            .stat-number {
                font-size: 21px;
            }

            .stat-label {
                font-size: 11px;
                white-space: normal;
            }

            .content-card {
                padding: 17px;
            }

            .filters-container {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .btn-limpiar {
                width: 100%;
            }

            .btn-registrar {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="max-w-7xl mx-auto px-6 recepcion-container">

        <!-- BIENVENIDA Y BOTÓN -->
        <div class="welcome-box">
            <div>
                <h1>Gestión de citas</h1>
                <p class="mt-2 text-sm">
                    Administra las citas médicas, asigna médicos y gestiona las solicitudes.
                </p>
            </div>

            <a href="{{ route('recepcionista.citas.crear') }}"
               class="btn-registrar">
                <span style="font-size:18px;">＋</span>
                Registrar nueva cita
            </a>
        </div>

        <!-- MENSAJES -->
        @if (session('success'))
            <div class="mb-5 p-4 rounded-lg bg-green-50 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-lg bg-red-50 text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- ESTADÍSTICAS -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div>
                    <div class="stat-number">{{ $citas->count() }}</div>
                    <div class="stat-label">Total de citas</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div>
                    <div class="stat-number">
                        {{ $citas->where('estado', 'pendiente')->count() }}
                    </div>
                    <div class="stat-label">Pendientes</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✓</div>
                <div>
                    <div class="stat-number">
                        {{ $citas->where('estado', 'confirmada')->count() }}
                    </div>
                    <div class="stat-label">Confirmadas</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✕</div>
                <div>
                    <div class="stat-number">
                        {{ $citas->where('estado', 'cancelada')->count() }}
                    </div>
                    <div class="stat-label">Canceladas</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✓</div>
                <div>
                    <div class="stat-number">
                        {{ $citas->where('estado', 'completada')->count() }}
                    </div>
                    <div class="stat-label">Completadas</div>
                </div>
            </div>

        </div>

        <!-- LISTADO -->
        <div class="content-card">

            <div class="mb-2">
                <h2 class="text-xl font-bold" style="color:#174a78;">
                    Solicitudes de citas
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Consulta y administra las citas registradas.
                </p>
            </div>

            <!-- FILTROS ORGANIZADOS -->
            <div class="filters-container">

                <div class="filter-group">
                    <label for="buscarPaciente">Buscar paciente</label>
                    <input
                        type="text"
                        id="buscarPaciente"
                        class="form-control"
                        placeholder="Escribe el nombre del paciente..."
                    >
                </div>

                <div class="filter-group">
                    <label for="filtroEstado">Estado de la cita</label>
                    <select id="filtroEstado" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="confirmada">Confirmada</option>
                        <option value="cancelada">Cancelada</option>
                        <option value="completada">Completada</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="filtroFecha">Fecha de la cita</label>
                    <input type="date" id="filtroFecha" class="form-control">
                </div>

                <button
                    type="button"
                    onclick="limpiarFiltros()"
                    class="btn-limpiar">
                    Limpiar filtros
                </button>

            </div>

            <!-- TABLA -->
            <div class="table-container">
                <table class="table-citas">
                    <thead>
                        <tr>
                            <th>PACIENTE</th>
                            <th>IDENTIFICACIÓN</th>
                            <th>MÉDICO</th>
                            <th>ESPECIALIDAD</th>
                            <th>FECHA</th>
                            <th>HORA</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody id="tablaCitas">

                        @forelse ($citas as $cita)
                            <tr
                                data-paciente="{{ strtolower(($cita->paciente->nombre ?? '') . ' ' . ($cita->paciente->apellido ?? '')) }}"
                                data-estado="{{ $cita->estado }}"
                                data-fecha="{{ \Carbon\Carbon::parse($cita->fecha)->format('Y-m-d') }}"
                            >

                                <td class="font-semibold">
                                    {{ $cita->paciente->nombre ?? '' }}
                                    {{ $cita->paciente->apellido ?? '' }}
                                </td>

                                <td>
                                    {{ $cita->paciente->identificacion ?? '—' }}
                                </td>

                                <td>
                                    Dr. {{ $cita->medico->nombre ?? '' }}
                                    {{ $cita->medico->apellido ?? '' }}
                                </td>

                                <td>
                                    {{ $cita->medico->especialidad ?? '—' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }}
                                </td>

                                <td>
                                    <span class="estado {{ $cita->estado }}">
                                        {{ ucfirst($cita->estado) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="acciones">

                                        @if ($cita->estado === 'pendiente')
                                            <form
                                                action="{{ route('recepcionista.citas.confirmar', $cita->id) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn-confirmar">
                                                    Confirmar
                                                </button>
                                            </form>
                                        @endif

                                        @if (in_array($cita->estado, ['pendiente', 'confirmada']))
                                            <form
                                                action="{{ route('recepcionista.citas.cancelar', $cita->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Deseas cancelar esta cita?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn-cancelar">
                                                    Cancelar
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-10 text-gray-500">
                                    No hay citas registradas.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="sinResultados" style="display:none;">
                            <td colspan="8" class="text-center py-8 text-gray-500">
                                No se encontraron citas con esos filtros.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>

        <!-- VOLVER -->
        <div class="mt-6">
            <a href="{{ route('dashboard.recepcionista') }}"
               class="volver-link">
                ← Volver al panel principal
            </a>
        </div>

    </div>

    <!-- FILTROS -->
    <script>
        const buscarPaciente = document.getElementById('buscarPaciente');
        const filtroEstado = document.getElementById('filtroEstado');
        const filtroFecha = document.getElementById('filtroFecha');
        const filas = document.querySelectorAll('#tablaCitas tr[data-paciente]');
        const sinResultados = document.getElementById('sinResultados');

        function filtrarCitas() {
            const texto = buscarPaciente.value.toLowerCase().trim();
            const estado = filtroEstado.value;
            const fecha = filtroFecha.value;

            let visibles = 0;

            filas.forEach(fila => {
                const paciente = fila.dataset.paciente;
                const estadoCita = fila.dataset.estado;
                const fechaCita = fila.dataset.fecha;

                const coincidePaciente = paciente.includes(texto);
                const coincideEstado = !estado || estadoCita === estado;
                const coincideFecha = !fecha || fechaCita === fecha;

                const mostrar = coincidePaciente && coincideEstado && coincideFecha;

                fila.style.display = mostrar ? '' : 'none';

                if (mostrar) {
                    visibles++;
                }
            });

            if (sinResultados) {
                sinResultados.style.display = visibles === 0 ? '' : 'none';
            }
        }

        function limpiarFiltros() {
            buscarPaciente.value = '';
            filtroEstado.value = '';
            filtroFecha.value = '';
            filtrarCitas();
        }

        buscarPaciente.addEventListener('input', filtrarCitas);
        filtroEstado.addEventListener('change', filtrarCitas);
        filtroFecha.addEventListener('change', filtrarCitas);
    </script>

</x-app-layout>

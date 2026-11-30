<x-app-layout>

    <style>
        .reportes-container {
            padding: 30px 0;
        }

        .reportes-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px rgba(23, 74, 120, .15);
        }

        .reportes-header h1 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .reportes-header p {
            color: #e3f2fd;
            font-size: 14px;
        }

        .filtro-box {
            background: white;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .filtro-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            align-items: end;
        }

        .filtro-box label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #174a78;
            margin-bottom: 7px;
        }

        .filtro-box input {
            width: 100%;
            padding: 10px;
            border: 1px solid #dce5ef;
            border-radius: 8px;
        }

        .btn-filtrar {
            background: #174a78;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-filtrar:hover {
            background: #2389b8;
        }

        .reportes-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 25px;
        }

        .grafico-card {
            background: white;
            padding: 24px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
            min-width: 0;
        }

        .grafico-card h2 {
            color: #174a78;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .grafico-card p {
            color: #8795a7;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .grafico-contenedor {
            position: relative;
            height: 300px;
        }

        .grafico-completo {
            grid-column: 1 / -1;
        }

        .tabla-card {
            background: white;
            padding: 24px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
            margin-bottom: 25px;
            overflow-x: auto;
        }

        .tabla-card h2 {
            color: #174a78;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .tabla-reportes {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        .tabla-reportes th {
            background: #edf5fb;
            color: #174a78;
            padding: 13px;
            text-align: left;
            font-size: 12px;
        }

        .tabla-reportes td {
            padding: 13px;
            border-bottom: 1px solid #edf1f5;
            color: #52647a;
            font-size: 13px;
        }

        .tabla-reportes tr:last-child td {
            border-bottom: none;
        }

        .estado {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .estado-pendiente {
            background: #fff7e5;
            color: #a87512;
        }

        .estado-confirmada {
            background: #e5f7f1;
            color: #087b57;
        }

        .estado-cancelada {
            background: #fdeaea;
            color: #c13d3d;
        }

        .estado-completada {
            background: #f1edfc;
            color: #7655b5;
        }

        .sin-datos {
            text-align: center;
            color: #8795a7;
            padding: 25px !important;
        }

        .acciones-reportes {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .btn-imprimir {
            background: #eaf4fb;
            color: #174a78;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-imprimir:hover {
            background: #d7eaf8;
        }

        .btn-excel {
            background: #087b57;
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: .2s;
        }

        .btn-excel:hover {
            background: #056344;
        }

        @media(max-width: 800px) {
            .reportes-grid {
                grid-template-columns: 1fr;
            }

            .grafico-completo {
                grid-column: auto;
            }
        }

        @media print {
            body {
                background: white !important;
            }

            .sidebar,
            .topbar,
            .filtro-box,
            .acciones-reportes {
                display: none !important;
            }

            .page-content {
                padding: 0 !important;
            }

            .grafico-card,
            .tabla-card {
                box-shadow: none;
                border: 1px solid #ddd;
                break-inside: avoid;
            }
        }
    </style>

    <div class="reportes-container">
        <div class="max-w-7xl mx-auto px-6">

            <!-- ENCABEZADO -->
            <div class="reportes-header">
                <h1>Informes y estadísticas</h1>
                <p>
                    Análisis general del funcionamiento del centro médico.
                    Consulta los resultados y el comportamiento de las citas.
                </p>
            </div>

            <!-- FILTROS -->
            <div class="filtro-box">
                <form method="GET" action="{{ route('reportes.index') }}">
                    <div class="filtro-grid">

                        <div>
                            <label for="fecha_inicio">Fecha inicial</label>
                            <input
                                type="date"
                                id="fecha_inicio"
                                name="fecha_inicio"
                                value="{{ $fechaInicio }}">
                        </div>

                        <div>
                            <label for="fecha_fin">Fecha final</label>
                            <input
                                type="date"
                                id="fecha_fin"
                                name="fecha_fin"
                                value="{{ $fechaFin }}">
                        </div>

                        <div>
                            <button type="submit" class="btn-filtrar">
                                Aplicar filtros
                            </button>

                            <a href="{{ route('reportes.index') }}"
                               style="margin-left:10px; color:#174a78; font-size:13px; font-weight:700;">
                                Limpiar
                            </a>
                        </div>

                    </div>
                </form>
            </div>

            <!-- ACCIONES -->
            <div class="acciones-reportes">

                <a href="{{ route('reportes.exportar', request()->only('fecha_inicio', 'fecha_fin')) }}"
                   class="btn-excel">
                    📥 Descargar Excel
                </a>

                <button onclick="window.print()" class="btn-imprimir">
                    🖨 Imprimir informes
                </button>

            </div>

            <!-- GRÁFICOS -->
            <div class="reportes-grid">

                <div class="grafico-card">
                    <h2>Estado de las citas</h2>
                    <p>Distribución de las citas según su estado.</p>

                    <div class="grafico-contenedor">
                        <canvas id="graficoEstados"></canvas>
                    </div>
                </div>

                <div class="grafico-card">
                    <h2>Citas por especialidad</h2>
                    <p>Comparación de citas por área médica.</p>

                    <div class="grafico-contenedor">
                        <canvas id="graficoEspecialidades"></canvas>
                    </div>
                </div>

                <div class="grafico-card grafico-completo">
                    <h2>Citas por médico</h2>
                    <p>Número de citas asignadas a cada profesional.</p>

                    <div class="grafico-contenedor">
                        <canvas id="graficoMedicos"></canvas>
                    </div>
                </div>

                <div class="grafico-card grafico-completo">
                    <h2>Comportamiento de las citas</h2>
                    <p>Cantidad de citas registradas por fecha.</p>

                    <div class="grafico-contenedor">
                        <canvas id="graficoFechas"></canvas>
                    </div>
                </div>

            </div>

            <!-- TABLA DE MÉDICOS -->
            <div class="tabla-card">
                <h2>Detalle de citas por médico</h2>

                <table class="tabla-reportes">
                    <thead>
                        <tr>
                            <th>Médico</th>
                            <th>Especialidad</th>
                            <th>Total de citas</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($citasPorMedico as $item)
                            <tr>
                                <td>{{ $item->nombre }} {{ $item->apellido }}</td>
                                <td>{{ $item->especialidad }}</td>
                                <td><strong>{{ $item->total }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="sin-datos">
                                    No hay citas registradas para este período.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- TABLA DE ESTADOS -->
            <div class="tabla-card">
                <h2>Resumen de estados</h2>

                <table class="tabla-reportes">
                    <thead>
                        <tr>
                            <th>Estado</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($citasPorEstado as $item)
                            <tr>
                                <td>
                                    <span class="estado estado-{{ $item->estado }}">
                                        {{ ucfirst($item->estado) }}
                                    </span>
                                </td>
                                <td><strong>{{ $item->total }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="sin-datos">
                                    No hay información disponible.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- CHART.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const estados = @json($citasPorEstado->pluck('total'));
            const etiquetasEstados = @json($citasPorEstado->pluck('estado'));

            const especialidades = @json($citasPorEspecialidad->pluck('especialidad'));
            const totalesEspecialidades = @json($citasPorEspecialidad->pluck('total'));

            const medicos = @json($citasPorMedico->map(function ($item) {
                return $item->nombre . ' ' . $item->apellido;
            }));

            const totalesMedicos = @json($citasPorMedico->pluck('total'));

            const fechas = @json($citasPorFecha->pluck('fecha'));
            const totalesFechas = @json($citasPorFecha->pluck('total'));

            const coloresEstados = {
                pendiente: '#e5ad35',
                confirmada: '#20a58a',
                cancelada: '#dc6262',
                completada: '#8b70c7'
            };

            const colores = etiquetasEstados.map(estado =>
                coloresEstados[estado] || '#2389b8'
            );

            // GRÁFICO CIRCULAR DE ESTADOS
            new Chart(document.getElementById('graficoEstados'), {
                type: 'doughnut',
                data: {
                    labels: etiquetasEstados.map(e =>
                        e.charAt(0).toUpperCase() + e.slice(1)
                    ),
                    datasets: [{
                        data: estados,
                        backgroundColor: colores,
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    cutout: '62%'
                }
            });

            // GRÁFICO DE ESPECIALIDADES
            new Chart(document.getElementById('graficoEspecialidades'), {
                type: 'bar',
                data: {
                    labels: especialidades,
                    datasets: [{
                        label: 'Cantidad de citas',
                        data: totalesEspecialidades,
                        backgroundColor: '#2389b8',
                        borderRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // GRÁFICO DE MÉDICOS
            new Chart(document.getElementById('graficoMedicos'), {
                type: 'bar',
                data: {
                    labels: medicos,
                    datasets: [{
                        label: 'Citas asignadas',
                        data: totalesMedicos,
                        backgroundColor: '#174a78',
                        borderRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // GRÁFICO DE CITAS POR FECHA
            new Chart(document.getElementById('graficoFechas'), {
                type: 'line',
                data: {
                    labels: fechas,
                    datasets: [{
                        label: 'Citas registradas',
                        data: totalesFechas,
                        borderColor: '#2389b8',
                        backgroundColor: 'rgba(35,137,184,.15)',
                        fill: true,
                        tension: .35,
                        pointRadius: 4,
                        pointBackgroundColor: '#174a78'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

        });
    </script>

</x-app-layout>

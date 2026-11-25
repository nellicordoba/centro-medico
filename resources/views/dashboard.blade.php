<x-app-layout>

    <style>
        .dashboard-container {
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

        .dashboard-subtitle {
            font-size: 21px;
            font-weight: 800;
            color: #174a78;
            margin-bottom: 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 22px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #ffffff;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-left: 5px solid #2584b8;
            transition: transform .2s, box-shadow .2s;
            display: block;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            z-index: 2;
            pointer-events: auto;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.09);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 15px;
            background: #eaf4fb;
        }

        .stat-card h3 {
            color: #718096;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .stat-card strong {
            color: #174a78;
            font-size: 30px;
            font-weight: 800;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .quick-card {
            position: relative;
            z-index: 2;
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            text-decoration: none;
            color: #263445;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e8edf3;
            transition: .2s;
            display: block;
            cursor: pointer;
            pointer-events: auto;
        }

        .quick-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 22px rgba(0,0,0,0.09);
            border-color: #2584b8;
        }

        .quick-icon {
            width: 55px;
            height: 55px;
            background: #eaf4fb;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
            margin-bottom: 17px;
        }

        .quick-card h3 {
            font-size: 17px;
            font-weight: 800;
            color: #174a78;
            margin-bottom: 8px;
        }

        .quick-card p {
            font-size: 13px;
            color: #718096;
            line-height: 1.6;
        }

        .module-label {
            display: inline-block;
            margin-top: 14px;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            background: #f1f5f9;
            padding: 5px 10px;
            border-radius: 20px;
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

    <div class="dashboard-container">
        <div class="max-w-7xl mx-auto px-6">

            <div class="welcome-box">
                <h1>¡Bienvenido al Centro Médico!</h1>
                <p>
                    Administra la información y los servicios de tu centro médico
                    desde un solo lugar.
                </p>
            </div>

            <h2 class="dashboard-subtitle">
                Resumen general
            </h2>

            <div class="dashboard-grid">

                <!-- Pacientes -->
                <a href="{{ route('pacientes.index') }}" class="stat-card">
                    <div class="stat-icon">👥</div>
                    <h3>Pacientes registrados</h3>
                    <strong>{{ \App\Models\Paciente::count() }}</strong>
                </a>

                <!-- Médicos -->
                <a href="{{ route('medicos.index') }}"
                   class="stat-card"
                   style="border-left-color:#20a58a;">

                    <div class="stat-icon" style="background:#e5f7f1;">🩺</div>
                    <h3>Médicos registrados</h3>
                    <strong>{{ \App\Models\Medico::count() }}</strong>
                </a>

                <!-- Citas -->
                <a href="{{ route('citas.index') }}"
                   class="stat-card"
                   style="border-left-color:#e5ad35;">

                    <div class="stat-icon" style="background:#fff7e5;">📅</div>
                    <h3>Citas médicas</h3>
                    <strong>{{ \App\Models\Cita::count() }}</strong>
                </a>

                <!-- Horarios médicos -->
                <a href="{{ route('disponibilidades-medicos.index') }}"
                   class="stat-card"
                   style="border-left-color:#2584b8;">

                    <div class="stat-icon">🕒</div>
                    <h3>Horarios registrados</h3>
                    <strong>{{ \App\Models\DisponibilidadMedico::count() }}</strong>
                </a>

                <!-- Consultas -->
                <div class="stat-card"
                     style="border-left-color:#8b70c7; cursor:default;">

                    <div class="stat-icon" style="background:#f1edfc;">📋</div>
                    <h3>Consultas realizadas</h3>
                    <strong>0</strong>
                </div>

                <!-- Recepcionistas -->
                <a href="{{ route('usuarios.index') }}"
                   class="stat-card"
                   style="border-left-color:#d17b35;">

                    <div class="stat-icon" style="background:#fff1e5;">🧑‍💼</div>
                    <h3>Recepcionistas registrados</h3>
                    <strong>
                        {{ \App\Models\User::where('rol', 'recepcionista')->count() }}
                    </strong>
                </a>

            </div>

            <h2 class="dashboard-subtitle">
                Accesos rápidos
            </h2>

            <div class="quick-grid">

                <!-- Pacientes -->
                <a href="{{ route('pacientes.index') }}" class="quick-card">
                    <div class="quick-icon">👥</div>
                    <h3>Gestión de pacientes</h3>
                    <p>
                        Registrar, consultar, editar y administrar
                        la información de los pacientes.
                    </p>
                    <span class="module-label">Módulo disponible</span>
                </a>

                <!-- Médicos -->
                <a href="{{ route('medicos.index') }}" class="quick-card">
                    <div class="quick-icon">🩺</div>
                    <h3>Gestión de médicos</h3>
                    <p>
                        Administrar los datos personales,
                        identificaciones y especialidades médicas.
                    </p>
                    <span class="module-label">Módulo disponible</span>
                </a>

                <!-- Citas -->
                <a href="{{ route('citas.index') }}" class="quick-card">
                    <div class="quick-icon">📅</div>
                    <h3>Citas médicas</h3>
                    <p>
                        Organizar horarios, asignar médicos
                        y programar citas para los pacientes.
                    </p>
                    <span class="module-label">Módulo disponible</span>
                </a>

                <!-- Horarios de médicos -->
                <a href="{{ route('disponibilidades-medicos.index') }}" class="quick-card">
                    <div class="quick-icon">🕒</div>
                    <h3>Horarios de médicos</h3>
                    <p>
                        Registrar, consultar y administrar los días,
                        horas de atención y duración de las consultas
                        de cada médico.
                    </p>
                    <span class="module-label">Módulo disponible</span>
                </a>

                <!-- Recepcionistas -->
                <a href="{{ route('usuarios.index') }}" class="quick-card">
                    <div class="quick-icon">🧑‍💼</div>
                    <h3>Gestión de recepcionistas</h3>
                    <p>
                        Registrar nuevas cuentas de recepción
                        y consultar los recepcionistas del centro médico.
                    </p>
                    <span class="module-label">Módulo disponible</span>
                </a>

                <!-- Reportes -->
                <div class="quick-card" style="cursor:default;">
                    <div class="quick-icon">📊</div>
                    <h3>Reportes</h3>
                    <p>
                        Consultar estadísticas e información
                        general sobre el funcionamiento del centro médico.
                    </p>
                    <span class="module-label">Próximamente</span>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>

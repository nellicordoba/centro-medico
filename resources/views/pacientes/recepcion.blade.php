
<x-app-layout>

    <style>
        .dashboard-container { padding: 30px 0; }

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
        }

        .stat-icon, .quick-icon {
            width: 55px;
            height: 55px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
            margin-bottom: 17px;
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
            font-size: 22px;
            font-weight: 800;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .quick-card {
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
        }

        .quick-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 22px rgba(0,0,0,0.09);
            border-color: #2584b8;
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

        .available-label {
            color: #087c61;
            background: #e5f7f1;
        }

        @media (max-width: 640px) {
            .welcome-box { padding: 25px; }
            .welcome-box h1 { font-size: 23px; }
        }
    </style>

    <div class="dashboard-container">
        <div class="max-w-7xl mx-auto px-6">

            <!-- BIENVENIDA -->
            <div class="welcome-box">
                <h1>¡Bienvenido al área de recepción!</h1>
                <p>
                    Gestiona la atención de los pacientes,
                    organiza las citas y apoya el funcionamiento
                    del centro médico.
                </p>
            </div>

            <!-- RESUMEN -->
            <h2 class="dashboard-subtitle">
                Resumen de recepción
            </h2>

            <div class="dashboard-grid">

                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <h3>Pacientes</h3>
                    <strong>Consultar</strong>
                </div>

                <div class="stat-card" style="border-left-color:#20a58a;">
                    <div class="stat-icon" style="background:#e5f7f1;">
                        📅
                    </div>
                    <h3>Agenda de citas</h3>
                    <strong>Gestionar</strong>
                </div>

                <div class="stat-card" style="border-left-color:#e5ad35;">
                    <div class="stat-icon" style="background:#fff7e5;">
                        ⏳
                    </div>
                    <h3>Solicitudes pendientes</h3>
                    <strong>Revisar</strong>
                </div>

            </div>

            <!-- ACCESOS RÁPIDOS -->
            <h2 class="dashboard-subtitle">
                Accesos rápidos
            </h2>

            <div class="quick-grid">

                <!-- CONSULTAR PACIENTES -->
                <a href="{{ route('recepcionista.pacientes.index') }}"
                   class="quick-card">

                    <div class="quick-icon">👥</div>

                    <h3>Consultar pacientes</h3>

                    <p>
                        Consulta todos los pacientes registrados
                        en el centro médico y revisa sus datos
                        personales y de contacto.
                    </p>

                    <span class="module-label available-label">
                        Módulo disponible
                    </span>
                </a>

                <!-- REGISTRAR PACIENTE -->
                <a href="{{ route('recepcionista.pacientes.create') }}"
                   class="quick-card">

                    <div class="quick-icon">➕</div>

                    <h3>Registrar paciente</h3>

                    <p>
                        Registra nuevos pacientes y guarda
                        su información en el sistema.
                    </p>

                    <span class="module-label available-label">
                        Módulo disponible
                    </span>
                </a>

                <!-- GESTIONAR CITAS -->
                <a href="{{ route('recepcionista.citas') }}"
                   class="quick-card">

                    <div class="quick-icon">📅</div>

                    <h3>Gestionar citas</h3>

                    <p>
                        Revisa las solicitudes, confirma las citas
                        y cancela aquellas que no puedan realizarse.
                    </p>

                    <span class="module-label available-label">
                        Módulo disponible
                    </span>
                </a>

                <!-- CONSULTAR MÉDICOS -->
                <a href="{{ route('recepcionista.medicos.index') }}"
                   class="quick-card">

                    <div class="quick-icon">🩺</div>

                    <h3>Consultar médicos</h3>

                    <p>
                        Consulta los médicos registrados,
                        sus especialidades y datos de contacto.
                    </p>

                    <span class="module-label available-label">
                        Módulo disponible
                    </span>
                </a>

                <!-- HORARIOS DE MÉDICOS -->
                <a href="{{ route('disponibilidades-medicos.index') }}"
                   class="quick-card">

                    <div class="quick-icon">🕒</div>

                    <h3>Horarios de médicos</h3>

                    <p>
                        Consulta y administra los horarios
                        de disponibilidad del personal médico.
                    </p>

                    <span class="module-label available-label">
                        Módulo disponible
                    </span>
                </a>

                <!-- PERFIL -->
                <a href="{{ route('profile.edit') }}"
                   class="quick-card">

                    <div class="quick-icon">👤</div>

                    <h3>Mi perfil</h3>

                    <p>
                        Consulta y actualiza los datos
                        de tu cuenta.
                    </p>

                    <span class="module-label available-label">
                        Módulo disponible
                    </span>
                </a>

            </div>

        </div>
    </div>

</x-app-layout>

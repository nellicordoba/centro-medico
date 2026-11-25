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
            font-size: 25px;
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
            color: #166534;
            background: #dcfce7;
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
                <h1>¡Bienvenido a tu portal de paciente!</h1>

                <p>
                    Desde aquí puedes gestionar tus citas y consultar
                    tu información médica de manera sencilla y segura.
                </p>
            </div>

            <h2 class="dashboard-subtitle">
                Mi información
            </h2>

            <div class="dashboard-grid">

                <div class="stat-card">
                    <div class="stat-icon">👤</div>
                    <h3>Mi cuenta</h3>
                    <strong>Paciente</strong>
                </div>

                <div class="stat-card" style="border-left-color:#20a58a;">
                    <div class="stat-icon" style="background:#e5f7f1;">
                        📅
                    </div>
                    <h3>Mis citas</h3>
                    <strong>Consultar</strong>
                </div>

                <div class="stat-card" style="border-left-color:#e5ad35;">
                    <div class="stat-icon" style="background:#fff7e5;">
                        📋
                    </div>
                    <h3>Mi historial</h3>
                    <strong>Consultar</strong>
                </div>

            </div>

            <h2 class="dashboard-subtitle">
                Servicios disponibles
            </h2>

            <div class="quick-grid">

                <a href="{{ route('citas.paciente.solicitar') }}" class="quick-card">
                    <div class="quick-icon">📅</div>

                    <h3>Solicitar una cita</h3>

                    <p>
                        Solicita una cita médica seleccionando
                        el médico que necesitas.
                    </p>

                    <span class="module-label">Módulo disponible</span>
                </a>

                <a href="{{ route('citas.paciente') }}" class="quick-card">
                    <div class="quick-icon">🩺</div>

                    <h3>Mis citas médicas</h3>

                    <p>
                        Consulta tus citas programadas y revisa
                        el estado de tus solicitudes.
                    </p>

                    <span class="module-label">Módulo disponible</span>
                </a>

                <a href="{{ route('profile.edit') }}" class="quick-card">
                    <div class="quick-icon">👤</div>

                    <h3>Mi perfil</h3>

                    <p>
                        Consulta y actualiza la información
                        de tu cuenta personal.
                    </p>

                    <span class="module-label">Módulo disponible</span>
                </a>

                <a href="{{ route('historial.paciente') }}" class="quick-card">
                    <div class="quick-icon">📋</div>

                    <h3>Mi historial médico</h3>

                    <p>
                        Consulta tus diagnósticos, tratamientos
                        y registros de atención médica.
                    </p>

                    <span class="module-label">Módulo disponible</span>
                </a>

            </div>

        </div>
    </div>

</x-app-layout>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MEDCARE | Sistema de gestión</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: #f3f6fb;
            color: #263449;
        }

        .medical-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #173b70;
            color: white;
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 30px;
            border-bottom: 1px solid rgba(255,255,255,.18);
        }

        .brand-icon {
            background: #ffffff;
            color: #1763a6;
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
        }

        .brand h2 {
            font-size: 19px;
            margin: 0;
        }

        .brand small {
            color: #c8d9ef;
            font-size: 12px;
        }

        .menu-title {
            color: #a9c2e2;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 28px 10px 12px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e2ecf8;
            text-decoration: none;
            padding: 13px 12px;
            margin-bottom: 6px;
            border-radius: 9px;
            font-size: 15px;
            transition: .2s;
            cursor: pointer;
            position: relative;
            z-index: 2;
        }

        .menu a:hover,
        .menu a.active {
            background: #2860a0;
            color: white;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
            font-size: 18px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.18);
        }

        .sidebar-bottom form button {
            width: 100%;
            border: none;
            background: #d94b54;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .sidebar-bottom form button:hover {
            background: #bd3540;
        }

        .main-area {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .topbar h3 {
            margin: 0;
            font-size: 19px;
            color: #263f60;
        }

        .user-info {
            color: #52647a;
            font-size: 14px;
        }

        .page-content {
            padding: 30px;
        }

        @media (max-width: 750px) {
            .medical-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu-title {
                margin-top: 15px;
            }

            .menu a {
                margin: 0;
                padding: 10px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .topbar {
                padding: 0 18px;
            }

            .page-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>
    <div class="medical-layout">

        <aside class="sidebar">

            <div class="brand">
                <div class="brand-icon">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="27"
                         height="27"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="#174a78"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M6 3v6a6 6 0 0 0 12 0V3"/>
                        <path d="M4 3h4"/>
                        <path d="M16 3h4"/>
                        <path d="M12 15v2a4 4 0 0 0 8 0v-1"/>
                        <circle cx="20" cy="14" r="2"/>
                    </svg>
                </div>
                <div>
                    <h2>MEDCARE</h2>
                    <small>Sistema de gestión</small>
                </div>
            </div>

            <div class="menu-title">MENÚ PRINCIPAL</div>

            <nav class="menu">

                {{-- MENÚ DEL ADMINISTRADOR --}}
                @if(Auth::user()->rol === 'administrador')

                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="menu-icon">⌂</span>
                        Inicio
                    </a>

                    <a href="{{ route('pacientes.index') }}"
                       class="{{ request()->routeIs('pacientes.*') ? 'active' : '' }}">
                        <span class="menu-icon">♙</span>
                        Pacientes
                    </a>

                    <a href="{{ route('medicos.index') }}"
                       class="{{ request()->routeIs('medicos.*') ? 'active' : '' }}">
                        <span class="menu-icon">⚕</span>
                        Médicos
                    </a>

                    <a href="{{ route('citas.index') }}"
                       class="{{ request()->routeIs('citas.*') ? 'active' : '' }}">
                        <span class="menu-icon">▣</span>
                        Citas médicas
                    </a>

                    <a href="#" style="cursor:default;" onclick="return false;">
                        <span class="menu-icon">♡</span>
                        Consultas
                    </a>

                    {{-- REPORTES --}}
                    <a href="{{ route('reportes.index') }}"
                       class="{{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                        <span class="menu-icon">▤</span>
                        Reportes
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <span class="menu-icon">⚙</span>
                        Configuración
                    </a>

                {{-- MENÚ DEL PACIENTE --}}
                @elseif(Auth::user()->rol === 'paciente')

                    <a href="{{ route('dashboard.paciente') }}"
                       class="{{ request()->routeIs('dashboard.paciente') ? 'active' : '' }}">
                        <span class="menu-icon">⌂</span>
                        Inicio
                    </a>

                    <a href="#">
                        <span class="menu-icon">▣</span>
                        Solicitar cita
                    </a>

                    <a href="#">
                        <span class="menu-icon">📅</span>
                        Mis citas
                    </a>

                    <a href="{{ route('historial.paciente') }}"
                       class="{{ request()->routeIs('historial.paciente') ? 'active' : '' }}">
                        <span class="menu-icon">♡</span>
                        Mi historial
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <span class="menu-icon">⚙</span>
                        Mi perfil
                    </a>

                {{-- MENÚ DEL MÉDICO --}}
                @elseif(Auth::user()->rol === 'medico')

                    <a href="{{ route('dashboard.medico') }}"
                       class="{{ request()->routeIs('dashboard.medico') ? 'active' : '' }}">
                        <span class="menu-icon">⌂</span>
                        Inicio
                    </a>

                    <a href="{{ route('medico.mis-citas') }}"
                       class="{{ request()->routeIs('medico.mis-citas') ? 'active' : '' }}">
                        <span class="menu-icon">📅</span>
                        Mi agenda
                    </a>

                    <a href="{{ route('medico.mis-pacientes') }}"
                       class="{{ request()->routeIs('medico.mis-pacientes') ? 'active' : '' }}">
                        <span class="menu-icon">♙</span>
                        Mis pacientes
                    </a>

                    <a href="{{ route('medico.mis-citas') }}">
                        <span class="menu-icon">♡</span>
                        Consultas
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <span class="menu-icon">⚙</span>
                        Mi perfil
                    </a>

                {{-- MENÚ DE RECEPCIÓN --}}
                @elseif(Auth::user()->rol === 'recepcionista')

                    <a href="{{ route('dashboard.recepcionista') }}"
                       class="{{ request()->routeIs('dashboard.recepcionista') ? 'active' : '' }}">
                        <span class="menu-icon">⌂</span>
                        Inicio
                    </a>

                    <a href="#">
                        <span class="menu-icon">♙</span>
                        Pacientes
                    </a>

                    <a href="#">
                        <span class="menu-icon">📅</span>
                        Gestionar citas
                    </a>

                    <a href="#">
                        <span class="menu-icon">⚕</span>
                        Médicos
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <span class="menu-icon">⚙</span>
                        Mi perfil
                    </a>

                @endif

            </nav>

            <div class="sidebar-bottom">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">↪ Cerrar sesión</button>
                </form>
            </div>

        </aside>

        <div class="main-area">

            <header class="topbar">

                <h3>
                    @if(Auth::user()->rol === 'administrador')
                        Panel de administración | MEDCARE
                    @elseif(Auth::user()->rol === 'medico')
                        Panel médico | MEDCARE
                    @elseif(Auth::user()->rol === 'paciente')
                        Portal del paciente | MEDCARE
                    @elseif(Auth::user()->rol === 'recepcionista')
                        Panel de recepción | MEDCARE
                    @endif
                </h3>

                <div class="user-info">
                    Bienvenido, <strong>{{ Auth::user()->name }}</strong>
                </div>

            </header>

            <main class="page-content">
                {{ $slot }}
            </main>

        </div>
    </div>
</body>
</html>
<x-app-layout>

    <style>
        .usuarios-container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 20px;
        }

        .usuarios-header {
            background: linear-gradient(120deg, #174a78, #2389b8);
            color: white;
            padding: 28px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .usuarios-header h1 {
            font-size: 28px;
            font-weight: 800;
        }

        .usuarios-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        .btn-registrar {
            display: inline-block;
            background: #174a78;
            color: white;
            padding: 11px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .btn-registrar:hover {
            background: #2389b8;
        }

        .tabla-usuarios {
            width: 100%;
            border-collapse: collapse;
        }

        .tabla-usuarios th,
        .tabla-usuarios td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .tabla-usuarios th {
            background: #edf4fa;
            color: #174a78;
        }

        .estado {
            background: #dcfce7;
            color: #166534;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .mensaje {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .volver {
            color: #174a78;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
    </style>

    <div class="usuarios-container">

        <div class="usuarios-header">
            <h1>Gestión de recepcionistas</h1>
            <p>Administra las cuentas del personal de recepción.</p>
        </div>

        <div class="usuarios-card">

            @if(session('success'))
                <div class="mensaje">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('usuarios.create') }}" class="btn-registrar">
                + Registrar recepcionista
            </a>

            <div style="overflow-x:auto;">
                <table class="tabla-usuarios">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo electrónico</th>
                            <th>Rol</th>
                            <th>Fecha de registro</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($usuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->name }}</td>
                                <td>{{ $usuario->email }}</td>
                                <td>
                                    <span class="estado">
                                        Recepcionista
                                    </span>
                                </td>
                                <td>
                                    {{ $usuario->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;padding:25px;">
                                    Todavía no hay recepcionistas registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="{{ route('dashboard') }}" class="volver">
                ← Volver al panel principal
            </a>

        </div>
    </div>

</x-app-layout>

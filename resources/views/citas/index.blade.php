<x-app-layout>

    <div style="padding: 30px; max-width: 1400px; margin: auto;">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; flex-wrap:wrap; gap:15px;">

            <div>
                <h1 style="font-size:28px; font-weight:bold; color:#1e3a8a;">
                    Gestión de citas médicas
                </h1>

                <p style="color:#64748b;">
                    Administra y consulta las citas del centro médico.
                </p>
            </div>

            <a href="{{ route('citas.create') }}"
               style="background:#2563eb; color:white; padding:12px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">
                + Nueva cita
            </a>

        </div>

        @if(session('success'))
            <div style="background:#dcfce7; color:#166534; padding:15px; border-radius:8px; margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; border-radius:12px; padding:20px; box-shadow:0 3px 12px rgba(0,0,0,0.08); overflow-x:auto;">

            <table style="width:100%; border-collapse:collapse; min-width:900px;">

                <thead>
                    <tr style="background:#eff6ff; color:#1e40af;">
                        <th style="padding:14px; text-align:left;">Paciente</th>
                        <th style="padding:14px; text-align:left;">Médico</th>
                        <th style="padding:14px; text-align:left;">Fecha</th>
                        <th style="padding:14px; text-align:left;">Hora</th>
                        <th style="padding:14px; text-align:left;">Motivo</th>
                        <th style="padding:14px; text-align:left;">Estado</th>
                        <th style="padding:14px; text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($citas as $cita)

                        <tr style="border-bottom:1px solid #e2e8f0;">

                            <td style="padding:14px;">
                                {{ $cita->paciente->nombre }} {{ $cita->paciente->apellido }}
                            </td>

                            <td style="padding:14px;">
                                {{ $cita->medico->nombre }} {{ $cita->medico->apellido }}
                            </td>

                            <td style="padding:14px;">
                                {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                            </td>

                            <td style="padding:14px;">
                                {{ substr($cita->hora, 0, 5) }}
                            </td>

                            <td style="padding:14px;">
                                {{ $cita->motivo }}
                            </td>

                            <td style="padding:14px;">
                                {{ ucfirst($cita->estado) }}
                            </td>

                            <td style="padding:14px; text-align:center; white-space:nowrap;">

                                <a href="{{ route('citas.edit', $cita->id) }}"
                                   style="background:#f59e0b; color:white; padding:8px 12px; border-radius:6px; text-decoration:none;">
                                    Editar
                                </a>

                                <form action="{{ route('citas.destroy', $cita->id) }}"
                                      method="POST"
                                      style="display:inline-block;"
                                      onsubmit="return confirm('¿Estás segura de eliminar esta cita?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="background:#dc2626; color:white; padding:8px 12px; border:none; border-radius:6px; cursor:pointer;">
                                        Eliminar
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" style="padding:30px; text-align:center; color:#64748b;">
                                No hay citas médicas registradas.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>
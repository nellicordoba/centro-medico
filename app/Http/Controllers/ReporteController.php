<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Medico;
use App\Exports\CitasExport;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $fechaInicio = $request->fecha_inicio;
        $fechaFin = $request->fecha_fin;

        $consulta = Cita::with(['paciente', 'medico']);

        if ($fechaInicio) {
            $consulta->whereDate('fecha', '>=', $fechaInicio);
        }

        if ($fechaFin) {
            $consulta->whereDate('fecha', '<=', $fechaFin);
        }

        $totalCitas = (clone $consulta)->count();

        $pendientes = (clone $consulta)->where('estado', 'pendiente')->count();
        $confirmadas = (clone $consulta)->where('estado', 'confirmada')->count();
        $canceladas = (clone $consulta)->where('estado', 'cancelada')->count();
        $completadas = (clone $consulta)->where('estado', 'completada')->count();

        $citasPorMedico = (clone $consulta)
            ->join('medicos', 'citas.medico_id', '=', 'medicos.id')
            ->select(
                'medicos.id',
                'medicos.nombre',
                'medicos.apellido',
                'medicos.especialidad',
                DB::raw('COUNT(citas.id) as total')
            )
            ->groupBy(
                'medicos.id',
                'medicos.nombre',
                'medicos.apellido',
                'medicos.especialidad'
            )
            ->orderByDesc('total')
            ->get();

        $citasPorEspecialidad = (clone $consulta)
            ->join('medicos', 'citas.medico_id', '=', 'medicos.id')
            ->select(
                'medicos.especialidad',
                DB::raw('COUNT(citas.id) as total')
            )
            ->groupBy('medicos.especialidad')
            ->orderByDesc('total')
            ->get();

        $citasPorEstado = (clone $consulta)
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->get();

        $citasPorFecha = (clone $consulta)
            ->select(
                DB::raw('DATE(fecha) as fecha'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(DB::raw('DATE(fecha)'))
            ->orderBy('fecha')
            ->get();

        $totalPacientes = Paciente::count();
        $totalMedicos = Medico::count();

        return view('reportes.index', compact(
            'fechaInicio',
            'fechaFin',
            'totalCitas',
            'pendientes',
            'confirmadas',
            'canceladas',
            'completadas',
            'citasPorMedico',
            'citasPorEspecialidad',
            'citasPorEstado',
            'citasPorFecha',
            'totalPacientes',
            'totalMedicos'
        ));
    }

    public function exportar(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        return Excel::download(
            new CitasExport(
                $request->fecha_inicio,
                $request->fecha_fin
            ),
            'informes_citas.xlsx'
        );
    }
}

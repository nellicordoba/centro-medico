<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\HistorialMedico;
use App\Models\Paciente;
use App\Models\Medico;
use App\Models\Cita;
use Barryvdh\DomPDF\Facade\Pdf;

class HistorialMedicoController extends Controller
{
    // PACIENTE: consultar su propio historial
    public function index()
    {
        $paciente = Paciente::where(
            'usuario_id',
            Auth::id()
        )->firstOrFail();

        $historiales = HistorialMedico::with('medico')
            ->where('paciente_id', $paciente->id)
            ->orderBy('fecha_atencion', 'desc')
            ->get();

        return view('paciente.historial-medico', compact(
            'paciente',
            'historiales'
        ));
    }

    // PACIENTE: descargar su historial médico en PDF
    public function descargar()
    {
        $paciente = Paciente::where(
            'usuario_id',
            Auth::id()
        )->firstOrFail();

        $historiales = HistorialMedico::with('medico')
            ->where('paciente_id', $paciente->id)
            ->orderBy('fecha_atencion', 'desc')
            ->get();

        $pdf = Pdf::loadView(
            'paciente.historial-medico-pdf',
            compact('paciente', 'historiales')
        );

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('historial_medico.pdf');
    }

    // MÉDICO: mostrar formulario de consulta
    public function create($id)
    {
        $medico = Medico::where('usuario_id', Auth::id())
            ->firstOrFail();

        $cita = Cita::with(['paciente', 'historialMedico'])
            ->where('medico_id', $medico->id)
            ->findOrFail($id);

        if ($cita->estado !== 'confirmada') {
            return redirect()
                ->route('medico.mis-citas')
                ->with('error', 'Solo puedes registrar consultas de citas confirmadas.');
        }

        if ($cita->historialMedico) {
            return redirect()
                ->route('medico.mis-citas')
                ->with('error', 'Esta cita ya tiene una consulta registrada.');
        }

        return view('medico.consultas.create', compact('cita'));
    }

    // MÉDICO: guardar consulta
    public function store(Request $request, $id)
    {
        $medico = Medico::where('usuario_id', Auth::id())
            ->firstOrFail();

        $cita = Cita::with('historialMedico')
            ->where('medico_id', $medico->id)
            ->findOrFail($id);

        if ($cita->estado !== 'confirmada') {
            return redirect()
                ->route('medico.mis-citas')
                ->with('error', 'Esta cita no está confirmada y no puede registrarse como consulta.');
        }

        if ($cita->historialMedico) {
            return redirect()
                ->route('medico.mis-citas')
                ->with('error', 'Esta cita ya tiene una consulta registrada.');
        }

        $request->validate([
            'diagnostico' => 'required|string|max:255',
            'tratamiento' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ], [
            'diagnostico.required' => 'Debes ingresar el diagnóstico.',
            'diagnostico.max' => 'El diagnóstico no puede superar los 255 caracteres.',
        ]);

        DB::transaction(function () use ($request, $cita, $medico) {

            HistorialMedico::create([
                'cita_id' => $cita->id,
                'paciente_id' => $cita->paciente_id,
                'medico_id' => $medico->id,
                'fecha_atencion' => now()->toDateString(),
                'diagnostico' => $request->diagnostico,
                'tratamiento' => $request->tratamiento,
                'observaciones' => $request->observaciones,
            ]);

            $cita->update([
                'estado' => 'completada',
            ]);
        });

        return redirect()
            ->route('medico.mis-citas')
            ->with('success', 'Consulta médica registrada correctamente.');
    }
}

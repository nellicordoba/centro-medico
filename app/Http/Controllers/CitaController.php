<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Medico;
use App\Models\DisponibilidadMedico;
use App\Models\ExcepcionMedico;

class CitaController extends Controller
{
    private function horarioOcupado($medicoId, $fecha, $hora, $ignorarCitaId = null)
    {
        $consulta = Cita::where('medico_id', $medicoId)
            ->whereDate('fecha', $fecha)
            ->whereTime('hora', $hora)
            ->whereIn('estado', ['pendiente', 'confirmada']);

        if ($ignorarCitaId) {
            $consulta->where('id', '!=', $ignorarCitaId);
        }

        return $consulta->exists();
    }

    // VALIDAR QUE LA CITA ESTÉ DENTRO DEL HORARIO DEL MÉDICO
    private function validarHorarioDisponible($medicoId, $fecha, $hora)
    {
        $diaSemana = Carbon::parse($fecha)->dayOfWeek;

        $horaCita = Carbon::parse($fecha . ' ' . $hora);

        // Buscar excepción para ese médico y esa fecha
        $excepcion = DB::table('excepciones_medicos')
            ->where('medico_id', $medicoId)
            ->whereDate('fecha', $fecha)
            ->first();

        // Si el médico tiene el día bloqueado
        if ($excepcion && $excepcion->tipo === 'bloqueo') {
            return 'El médico no tiene disponibilidad para esa fecha.';
        }

        // Obtener los horarios semanales activos
        $disponibilidades = DisponibilidadMedico::where('medico_id', $medicoId)
            ->where('dia_semana', $diaSemana)
            ->where('activo', true)
            ->get();

        // Si existe un horario especial, reemplaza el horario habitual
        if ($excepcion && $excepcion->tipo === 'horario_especial') {

            if (!$excepcion->hora_inicio || !$excepcion->hora_fin) {
                return 'El horario especial del médico no está configurado correctamente.';
            }

            $horarios = collect([
                (object) [
                    'hora_inicio' => $excepcion->hora_inicio,
                    'hora_fin' => $excepcion->hora_fin,
                    'duracion_consulta' => $disponibilidades->first()->duracion_consulta ?? 30,
                ]
            ]);

        } else {
            $horarios = $disponibilidades;
        }

        if ($horarios->isEmpty()) {
            return 'El médico no tiene horario de atención configurado para ese día.';
        }

        $horaValida = false;

        foreach ($horarios as $horario) {

            $inicio = Carbon::parse($fecha . ' ' . $horario->hora_inicio);
            $fin = Carbon::parse($fecha . ' ' . $horario->hora_fin);

            $duracion = (int) $horario->duracion_consulta;

            if ($duracion <= 0) {
                $duracion = 30;
            }

            // La cita no puede comenzar antes de abrir ni al cerrar
            if ($horaCita->lt($inicio) || !$horaCita->lt($fin)) {
                continue;
            }

            // La consulta completa debe terminar antes del cierre
            $finCita = $horaCita->copy()->addMinutes($duracion);

            if ($finCita->gt($fin)) {
                continue;
            }

            // La hora debe coincidir con un espacio de consulta
            $minutosDesdeInicio = $inicio->diffInMinutes($horaCita);

            if ($minutosDesdeInicio % $duracion !== 0) {
                continue;
            }

            $horaValida = true;
            break;
        }

        if (!$horaValida) {
            return 'La hora seleccionada está fuera del horario de atención del médico o no corresponde a un espacio disponible.';
        }

        return null;
    }

    // LISTADO ADMINISTRATIVO
    public function index()
    {
        $citas = Cita::with(['paciente', 'medico'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora')
            ->get();

        return view('citas.index', compact('citas'));
    }

    // FORMULARIO ADMINISTRATIVO
    public function create()
    {
        $pacientes = Paciente::orderBy('nombre')->get();
        $medicos = Medico::orderBy('nombre')->get();

        return view('citas.create', compact('pacientes', 'medicos'));
    }

    // GUARDAR CITA ADMINISTRATIVA
    public function store(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'required|string|max:255',
        ]);

        if (Carbon::parse($request->fecha . ' ' . $request->hora)->isPast()) {
            return back()->withInput()->withErrors([
                'hora' => 'La hora seleccionada ya pasó.'
            ]);
        }

        $errorHorario = $this->validarHorarioDisponible(
            $request->medico_id,
            $request->fecha,
            $request->hora
        );

        if ($errorHorario) {
            return back()->withInput()->withErrors([
                'hora' => $errorHorario
            ]);
        }

        if ($this->horarioOcupado($request->medico_id, $request->fecha, $request->hora)) {
            return back()->withInput()->withErrors([
                'hora' => 'El médico ya tiene una cita en ese horario.'
            ]);
        }

        $pacienteOcupado = Cita::where('paciente_id', $request->paciente_id)
            ->whereDate('fecha', $request->fecha)
            ->whereTime('hora', $request->hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($pacienteOcupado) {
            return back()->withInput()->withErrors([
                'hora' => 'El paciente ya tiene una cita en ese horario.'
            ]);
        }

        Cita::create([
            'paciente_id' => $request->paciente_id,
            'medico_id' => $request->medico_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'motivo' => $request->motivo,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.index')
            ->with('success', 'Cita registrada correctamente.');
    }

    // FORMULARIO DE SOLICITUD DEL PACIENTE
    public function solicitar()
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $medicos = Medico::orderBy('especialidad')
            ->orderBy('nombre')
            ->get();

        return view('paciente.solicitar-cita', compact('paciente', 'medicos'));
    }

    // GUARDAR SOLICITUD DEL PACIENTE
    public function guardarSolicitud(Request $request)
    {
        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
        ]);

        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        if (Carbon::parse($request->fecha . ' ' . $request->hora)->isPast()) {
            return back()->withInput()->withErrors([
                'hora' => 'No puedes solicitar una cita en una hora que ya pasó.'
            ]);
        }

        $errorHorario = $this->validarHorarioDisponible(
            $request->medico_id,
            $request->fecha,
            $request->hora
        );

        if ($errorHorario) {
            return back()->withInput()->withErrors([
                'hora' => $errorHorario
            ]);
        }

        if ($this->horarioOcupado($request->medico_id, $request->fecha, $request->hora)) {
            return back()->withInput()->withErrors([
                'hora' => 'El médico ya tiene una cita en ese horario.'
            ]);
        }

        $pacienteOcupado = Cita::where('paciente_id', $paciente->id)
            ->whereDate('fecha', $request->fecha)
            ->whereTime('hora', $request->hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($pacienteOcupado) {
            return back()->withInput()->withErrors([
                'hora' => 'Ya tienes una cita en ese horario.'
            ]);
        }

        Cita::create([
            'paciente_id' => $paciente->id,
            'medico_id' => $request->medico_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'motivo' => 'Solicitud de cita',
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.paciente')
            ->with('success', 'Solicitud de cita enviada correctamente.');
    }

    // MIS CITAS DEL PACIENTE
    public function misCitas()
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $citas = Cita::with('medico')
            ->where('paciente_id', $paciente->id)
            ->orderBy('fecha', 'desc')
            ->orderBy('hora')
            ->get();

        return view('paciente.mis-citas', compact('citas'));
    }

    // FORMULARIO PARA REAGENDAR
    public function formularioReagendar($id)
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $cita = Cita::where('paciente_id', $paciente->id)
            ->findOrFail($id);

        return view('paciente.reagendar-cita', compact('cita'));
    }

    // ACTUALIZAR FECHA DE CITA
    public function reagendar(Request $request, $id)
    {
        $request->validate([
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
        ]);

        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $cita = Cita::where('paciente_id', $paciente->id)
            ->findOrFail($id);

        if (!in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->withErrors([
                'fecha' => 'Esta cita no se puede reagendar.'
            ]);
        }

        if (Carbon::parse($request->fecha . ' ' . $request->hora)->isPast()) {
            return back()->withInput()->withErrors([
                'hora' => 'La hora seleccionada ya pasó.'
            ]);
        }

        $errorHorario = $this->validarHorarioDisponible(
            $cita->medico_id,
            $request->fecha,
            $request->hora
        );

        if ($errorHorario) {
            return back()->withInput()->withErrors([
                'hora' => $errorHorario
            ]);
        }

        if ($this->horarioOcupado(
            $cita->medico_id,
            $request->fecha,
            $request->hora,
            $cita->id
        )) {
            return back()->withInput()->withErrors([
                'hora' => 'El médico ya tiene una cita en ese horario.'
            ]);
        }

        $pacienteOcupado = Cita::where('paciente_id', $paciente->id)
            ->whereDate('fecha', $request->fecha)
            ->whereTime('hora', $request->hora)
            ->where('id', '!=', $cita->id)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($pacienteOcupado) {
            return back()->withInput()->withErrors([
                'hora' => 'Ya tienes otra cita en ese horario.'
            ]);
        }

        $cita->update([
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.paciente')
            ->with('success', 'Cita reagendada correctamente.');
    }

    // CANCELAR CITA DEL PACIENTE
    public function cancelarPaciente($id)
    {
        $paciente = Paciente::where('usuario_id', Auth::id())->firstOrFail();

        $cita = Cita::where('paciente_id', $paciente->id)
            ->findOrFail($id);

        if (!in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->withErrors([
                'estado' => 'Esta cita no se puede cancelar.'
            ]);
        }

        $cita->update(['estado' => 'cancelada']);

        return redirect()->route('citas.paciente')
            ->with('success', 'Cita cancelada correctamente.');
    }

    // GESTIÓN DE CITAS DE RECEPCIÓN
    public function gestionRecepcionista()
    {
        $citas = Cita::with(['paciente', 'medico'])
            ->orderByRaw("FIELD(estado, 'pendiente', 'confirmada', 'cancelada', 'completada')")
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('recepcionista.citas', compact('citas'));
    }

    // FORMULARIO PARA REGISTRAR CITA DESDE RECEPCIÓN
    public function formularioRegistroRecepcionista()
    {
        $pacientes = Paciente::orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        $medicos = Medico::orderBy('nombre')
            ->orderBy('apellido')
            ->get();

        return view('recepcionista.registrar-cita', compact('pacientes', 'medicos'));
    }

    // GUARDAR CITA DESDE RECEPCIÓN
    public function registrarDesdeRecepcion(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'nullable|string|max:255',
        ]);

        if (Carbon::parse($request->fecha . ' ' . $request->hora)->isPast()) {
            return back()->withInput()->withErrors([
                'hora' => 'No puedes registrar una cita en una hora que ya pasó.'
            ]);
        }

        $errorHorario = $this->validarHorarioDisponible(
            $request->medico_id,
            $request->fecha,
            $request->hora
        );

        if ($errorHorario) {
            return back()->withInput()->withErrors([
                'hora' => $errorHorario
            ]);
        }

        if ($this->horarioOcupado($request->medico_id, $request->fecha, $request->hora)) {
            return back()->withInput()->withErrors([
                'hora' => 'El médico ya tiene una cita en esa fecha y hora.'
            ]);
        }

        $pacienteOcupado = Cita::where('paciente_id', $request->paciente_id)
            ->whereDate('fecha', $request->fecha)
            ->whereTime('hora', $request->hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($pacienteOcupado) {
            return back()->withInput()->withErrors([
                'hora' => 'El paciente ya tiene otra cita en esa fecha y hora.'
            ]);
        }

        Cita::create([
            'paciente_id' => $request->paciente_id,
            'medico_id' => $request->medico_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'motivo' => $request->motivo ?: 'Cita registrada por recepción',
            'estado' => 'confirmada',
        ]);

        return redirect()->route('recepcionista.citas')
            ->with('success', 'La cita fue registrada y confirmada correctamente.');
    }

    // CONFIRMAR CITA DESDE RECEPCIÓN
    public function confirmar($id)
    {
        $cita = Cita::findOrFail($id);

        if ($cita->estado !== 'pendiente') {
            return back()->withErrors([
                'estado' => 'Solo se pueden confirmar citas pendientes.'
            ]);
        }

        $errorHorario = $this->validarHorarioDisponible(
            $cita->medico_id,
            $cita->fecha,
            $cita->hora
        );

        if ($errorHorario) {
            return back()->withErrors([
                'estado' => $errorHorario
            ]);
        }

        if ($this->horarioOcupado(
            $cita->medico_id,
            $cita->fecha,
            $cita->hora,
            $cita->id
        )) {
            return back()->withErrors([
                'estado' => 'El médico ya tiene otra cita en ese horario.'
            ]);
        }

        $pacienteOcupado = Cita::where('paciente_id', $cita->paciente_id)
            ->whereDate('fecha', $cita->fecha)
            ->whereTime('hora', $cita->hora)
            ->where('id', '!=', $cita->id)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($pacienteOcupado) {
            return back()->withErrors([
                'estado' => 'El paciente ya tiene otra cita en ese horario.'
            ]);
        }

        $cita->update(['estado' => 'confirmada']);

        return back()->with('success', 'Cita confirmada correctamente.');
    }

    // CANCELAR CITA DESDE RECEPCIÓN
    public function cancelar($id)
    {
        $cita = Cita::findOrFail($id);

        if (!in_array($cita->estado, ['pendiente', 'confirmada'])) {
            return back()->withErrors([
                'estado' => 'Esta cita no se puede cancelar.'
            ]);
        }

        $cita->update(['estado' => 'cancelada']);

        return back()->with('success', 'Cita cancelada correctamente.');
    }

    // EDITAR CITA ADMINISTRATIVA
    public function edit($id)
    {
        $cita = Cita::findOrFail($id);
        $pacientes = Paciente::orderBy('nombre')->get();
        $medicos = Medico::orderBy('nombre')->get();

        return view('citas.edit', compact('cita', 'pacientes', 'medicos'));
    }

    // ACTUALIZAR CITA ADMINISTRATIVA
    public function update(Request $request, $id)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'medico_id' => 'required|exists:medicos,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'required|string|max:255',
            'estado' => 'required|in:pendiente,confirmada,cancelada,completada',
        ]);

        if (Carbon::parse($request->fecha . ' ' . $request->hora)->isPast()) {
            return back()->withInput()->withErrors([
                'hora' => 'La hora seleccionada ya pasó.'
            ]);
        }

        $errorHorario = $this->validarHorarioDisponible(
            $request->medico_id,
            $request->fecha,
            $request->hora
        );

        if ($errorHorario) {
            return back()->withInput()->withErrors([
                'hora' => $errorHorario
            ]);
        }

        if ($this->horarioOcupado(
            $request->medico_id,
            $request->fecha,
            $request->hora,
            $id
        )) {
            return back()->withInput()->withErrors([
                'hora' => 'El médico ya tiene una cita en ese horario.'
            ]);
        }

        $pacienteOcupado = Cita::where('paciente_id', $request->paciente_id)
            ->whereDate('fecha', $request->fecha)
            ->whereTime('hora', $request->hora)
            ->where('id', '!=', $id)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();

        if ($pacienteOcupado) {
            return back()->withInput()->withErrors([
                'hora' => 'El paciente ya tiene otra cita en ese horario.'
            ]);
        }

        $cita = Cita::findOrFail($id);

        $cita->update([
            'paciente_id' => $request->paciente_id,
            'medico_id' => $request->medico_id,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'motivo' => $request->motivo,
            'estado' => $request->estado,
        ]);

        return redirect()->route('citas.index')
            ->with('success', 'Cita actualizada correctamente.');
    }

    // ELIMINAR CITA ADMINISTRATIVA
    public function destroy($id)
    {
        $cita = Cita::findOrFail($id);
        $cita->delete();

        return redirect()->route('citas.index')
            ->with('success', 'Cita eliminada correctamente.');
    }
}
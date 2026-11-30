<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Medico;
use App\Models\DisponibilidadMedico;

class DisponibilidadMedicoController extends Controller
{
    // DETERMINAR LA HORA DE CIERRE SEGÚN EL DÍA
    private function horaCierre($dia)
    {
        // Sábado
        if ((int) $dia === 6) {
            return '12:00';
        }

        // Lunes a viernes
        return '17:00';
    }

    // LISTAR HORARIOS DE LOS MÉDICOS
    public function index()
    {
        $disponibilidades = DisponibilidadMedico::with('medico')
            ->orderBy('medico_id')
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        return view('disponibilidades-medicos.index', compact('disponibilidades'));
    }

    // FORMULARIO PARA REGISTRAR HORARIO
    public function create()
    {
        $medicos = Medico::orderBy('nombre')->get();

        return view('disponibilidades-medicos.create', compact('medicos'));
    }

    // REGISTRAR O ACTUALIZAR UNO O VARIOS DÍAS
    public function store(Request $request)
    {
        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'hora_inicio' => 'required|date_format:H:i',
            'duracion_consulta' => 'required|integer|between:10,120',
        ], [
            'medico_id.required' => 'Debes seleccionar un médico.',
            'medico_id.exists' => 'El médico seleccionado no existe.',
            'hora_inicio.required' => 'Debes seleccionar la hora de inicio.',
            'duracion_consulta.between' => 'La duración debe estar entre 10 y 120 minutos.',
        ]);

        // OBTENER LOS DÍAS SELECCIONADOS
        $dias = $request->input('dias_semana');

        if (!is_array($dias)) {
            $dias = $request->filled('dia_semana')
                ? [$request->input('dia_semana')]
                : [];
        }

        // VALIDAR LOS DÍAS
        $validacionDias = Validator::make(
            ['dias_semana' => $dias],
            [
                'dias_semana' => 'required|array|min:1',
                'dias_semana.*' => 'required|integer|between:1,6|distinct',
            ],
            [
                'dias_semana.required' => 'Debes seleccionar al menos un día.',
                'dias_semana.min' => 'Debes seleccionar al menos un día.',
                'dias_semana.*.between' => 'Solo puedes seleccionar días de lunes a sábado.',
                'dias_semana.*.distinct' => 'No puedes seleccionar el mismo día dos veces.',
            ]
        );

        if ($validacionDias->fails()) {
            return back()
                ->withInput()
                ->withErrors($validacionDias);
        }

        // COMPROBAR HORARIOS ANTES DE GUARDAR
        foreach ($dias as $dia) {

            $horaFin = $this->horaCierre($dia);

            // VALIDAR HORA DE INICIO
            if ($request->hora_inicio >= $horaFin) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'hora_inicio' => 'La hora de inicio debe ser anterior a las '
                            . $horaFin . ' para el día ' . $this->nombreDia($dia) . '.'
                    ]);
            }

            // BUSCAR SI EL MÉDICO YA TIENE UN HORARIO ESE DÍA
            $horarioExistente = DisponibilidadMedico::where('medico_id', $request->medico_id)
                ->where('dia_semana', $dia)
                ->orderBy('id')
                ->first();

            // COMPROBAR CRUCES CON OTROS HORARIOS DEL MISMO MÉDICO
            $consultaCruce = DisponibilidadMedico::where('medico_id', $request->medico_id)
                ->where('dia_semana', $dia)
                ->where('activo', true)
                ->where('hora_inicio', '<', $horaFin)
                ->where('hora_fin', '>', $request->hora_inicio);

            // EXCLUIR EL HORARIO QUE SE VA A ACTUALIZAR
            if ($horarioExistente) {
                $consultaCruce->where('id', '!=', $horarioExistente->id);
            }

            if ($consultaCruce->exists()) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'dias_semana' => 'El médico ya tiene otro horario que se cruza el día '
                            . $this->nombreDia($dia) . '.'
                    ]);
            }
        }

        // REGISTRAR O ACTUALIZAR LOS HORARIOS
        DB::transaction(function () use ($request, $dias) {

            foreach ($dias as $dia) {

                $horaFin = $this->horaCierre($dia);

                // BUSCAR EL HORARIO DEL MÉDICO PARA ESE DÍA
                $disponibilidad = DisponibilidadMedico::where('medico_id', $request->medico_id)
                    ->where('dia_semana', $dia)
                    ->orderBy('id')
                    ->first();

                $datos = [
                    'medico_id' => $request->medico_id,
                    'dia_semana' => $dia,
                    'hora_inicio' => $request->hora_inicio,
                    'hora_fin' => $horaFin,
                    'duracion_consulta' => $request->duracion_consulta,
                    'activo' => true,
                ];

                // SI YA EXISTE, ACTUALIZAR
                if ($disponibilidad) {
                    $disponibilidad->update($datos);
                } else {
                    // SI NO EXISTE, CREAR
                    DisponibilidadMedico::create($datos);
                }
            }
        });

        return redirect()->route('disponibilidades-medicos.index')
            ->with('success', 'Los horarios fueron registrados o actualizados correctamente.');
    }

    // CONSULTAR UN HORARIO
    public function show(string $id)
    {
        $disponibilidad = DisponibilidadMedico::with('medico')
            ->findOrFail($id);

        return view('disponibilidades-medicos.show', compact('disponibilidad'));
    }

    // FORMULARIO PARA EDITAR
    public function edit(string $id)
    {
        $disponibilidad = DisponibilidadMedico::findOrFail($id);

        $medicos = Medico::orderBy('nombre')->get();

        return view('disponibilidades-medicos.edit', compact(
            'disponibilidad',
            'medicos'
        ));
    }

    // ACTUALIZAR UN HORARIO INDIVIDUAL
    public function update(Request $request, string $id)
    {
        $disponibilidad = DisponibilidadMedico::findOrFail($id);

        $request->validate([
            'medico_id' => 'required|exists:medicos,id',
            'dia_semana' => 'required|integer|between:1,6',
            'hora_inicio' => 'required|date_format:H:i',
            'duracion_consulta' => 'required|integer|between:10,120',
            'activo' => 'nullable|boolean',
        ], [
            'medico_id.required' => 'Debes seleccionar un médico.',
            'dia_semana.required' => 'Debes seleccionar un día.',
            'dia_semana.between' => 'Debes seleccionar un día de lunes a sábado.',
            'hora_inicio.required' => 'Debes seleccionar la hora de inicio.',
            'duracion_consulta.between' => 'La duración debe estar entre 10 y 120 minutos.',
        ]);

        // CALCULAR AUTOMÁTICAMENTE LA HORA DE CIERRE
        $horaFin = $this->horaCierre($request->dia_semana);

        if ($request->hora_inicio >= $horaFin) {
            return back()
                ->withInput()
                ->withErrors([
                    'hora_inicio' => 'La hora de inicio debe ser anterior a las ' . $horaFin . '.'
                ]);
        }

        // COMPROBAR CRUCES CON OTROS HORARIOS DEL MISMO MÉDICO
        $existe = DisponibilidadMedico::where('medico_id', $request->medico_id)
            ->where('dia_semana', $request->dia_semana)
            ->where('activo', true)
            ->where('id', '!=', $disponibilidad->id)
            ->where('hora_inicio', '<', $horaFin)
            ->where('hora_fin', '>', $request->hora_inicio)
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'hora_inicio' => 'El horario se cruza con otra disponibilidad registrada para este médico.'
                ]);
        }

        $disponibilidad->update([
            'medico_id' => $request->medico_id,
            'dia_semana' => $request->dia_semana,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $horaFin,
            'duracion_consulta' => $request->duracion_consulta,
            'activo' => $request->has('activo')
                ? $request->boolean('activo')
                : $disponibilidad->activo,
        ]);

        return redirect()->route('disponibilidades-medicos.index')
            ->with('success', 'Horario actualizado correctamente.');
    }

    // ELIMINAR HORARIO
    public function destroy(string $id)
    {
        $disponibilidad = DisponibilidadMedico::findOrFail($id);

        $disponibilidad->delete();

        return redirect()->route('disponibilidades-medicos.index')
            ->with('success', 'Horario eliminado correctamente.');
    }

    // CONVERTIR NÚMERO A NOMBRE DEL DÍA
    private function nombreDia($dia)
    {
        $dias = [
            1 => 'lunes',
            2 => 'martes',
            3 => 'miércoles',
            4 => 'jueves',
            5 => 'viernes',
            6 => 'sábado',
        ];

        return $dias[$dia] ?? 'seleccionado';
    }
}

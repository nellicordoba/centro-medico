<?php

namespace App\Exports;

use App\Models\Cita;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CitasExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $fechaInicio;
    protected $fechaFin;

    public function __construct($fechaInicio = null, $fechaFin = null)
    {
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
    }

    public function collection()
    {
        $consulta = Cita::with(['paciente', 'medico']);

        if ($this->fechaInicio) {
            $consulta->whereDate('fecha', '>=', $this->fechaInicio);
        }

        if ($this->fechaFin) {
            $consulta->whereDate('fecha', '<=', $this->fechaFin);
        }

        return $consulta->orderBy('fecha')->orderBy('hora')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Paciente',
            'Identificación',
            'Médico',
            'Especialidad',
            'Fecha',
            'Hora',
            'Motivo',
            'Estado',
        ];
    }

    public function map($cita): array
    {
        return [
            $cita->id,
            trim(($cita->paciente?->nombre ?? '') . ' ' . ($cita->paciente?->apellido ?? '')),
            $cita->paciente?->identificacion ?? '',
            trim(($cita->medico?->nombre ?? '') . ' ' . ($cita->medico?->apellido ?? '')),
            $cita->medico?->especialidad ?? '',
            $cita->fecha,
            $cita->hora,
            $cita->motivo ?? '',
            $cita->estado,
        ];
    }
}

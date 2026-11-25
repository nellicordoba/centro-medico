<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Corregir el nombre de la tabla
        Schema::rename('historial_medicos', 'historial_medico');

        // Agregar los campos que necesita el historial
        Schema::table('historial_medico', function (Blueprint $table) {

            $table->foreignId('paciente_id')
                ->constrained('pacientes')
                ->cascadeOnDelete();

            $table->foreignId('medico_id')
                ->constrained('medicos')
                ->cascadeOnDelete();

            $table->date('fecha_atencion');
            $table->string('diagnostico');
            $table->text('tratamiento')->nullable();
            $table->text('observaciones')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('historial_medico', function (Blueprint $table) {
            $table->dropForeign(['paciente_id']);
            $table->dropForeign(['medico_id']);

            $table->dropColumn([
                'paciente_id',
                'medico_id',
                'fecha_atencion',
                'diagnostico',
                'tratamiento',
                'observaciones'
            ]);
        });

        Schema::rename('historial_medico', 'historial_medicos');
    }
};
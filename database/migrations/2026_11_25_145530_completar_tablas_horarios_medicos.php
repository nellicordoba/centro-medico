<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Completar la tabla de disponibilidades
        Schema::table('disponibilidades_medicos', function (Blueprint $table) {
            $table->foreignId('medico_id')
                ->constrained('medicos')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('dia_semana');

            $table->time('hora_inicio');
            $table->time('hora_fin');

            $table->unsignedSmallInteger('duracion_consulta')->default(30);

            $table->boolean('activo')->default(true);
        });

        // Completar la tabla de excepciones
        Schema::table('excepciones_medicos', function (Blueprint $table) {
            $table->foreignId('medico_id')
                ->constrained('medicos')
                ->cascadeOnDelete();

            $table->date('fecha');

            $table->enum('tipo', ['bloqueo', 'horario_especial']);

            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();

            $table->string('motivo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('excepciones_medicos', function (Blueprint $table) {
            $table->dropForeign(['medico_id']);
            $table->dropColumn([
                'medico_id',
                'fecha',
                'tipo',
                'hora_inicio',
                'hora_fin',
                'motivo'
            ]);
        });

        Schema::table('disponibilidades_medicos', function (Blueprint $table) {
            $table->dropForeign(['medico_id']);
            $table->dropColumn([
                'medico_id',
                'dia_semana',
                'hora_inicio',
                'hora_fin',
                'duracion_consulta',
                'activo'
            ]);
        });
    }
};

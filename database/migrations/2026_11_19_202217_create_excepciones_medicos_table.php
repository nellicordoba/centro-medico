<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('excepciones_medicos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('medico_id')
                ->constrained('medicos')
                ->cascadeOnDelete();

            $table->date('fecha');

            // bloqueo o horario especial
            $table->enum('tipo', ['bloqueo', 'horario_especial']);

            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();

            $table->string('motivo')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('excepciones_medicos');
    }
};
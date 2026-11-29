
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historial_medico', function (Blueprint $table) {
            $table->foreignId('cita_id')
                ->nullable()
                ->unique()
                ->after('id')
                ->constrained('citas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('historial_medico', function (Blueprint $table) {
            $table->dropUnique(['cita_id']);
            $table->dropConstrainedForeignId('cita_id');
        });
    }
};

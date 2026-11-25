
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->string('motivo')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('citas')
            ->whereNull('motivo')
            ->update(['motivo' => 'No especificado']);

        Schema::table('citas', function (Blueprint $table) {
            $table->string('motivo')->nullable(false)->change();
        });
    }
};

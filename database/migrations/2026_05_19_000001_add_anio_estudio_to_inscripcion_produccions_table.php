<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inscripcion_produccions', function (Blueprint $table) {
            $table->unsignedTinyInteger('anio_estudio')->nullable()->after('fecha_inscripcion');
        });
    }

    public function down(): void
    {
        Schema::table('inscripcion_produccions', function (Blueprint $table) {
            $table->dropColumn('anio_estudio');
        });
    }
};

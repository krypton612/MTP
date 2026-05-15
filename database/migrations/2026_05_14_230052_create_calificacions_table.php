<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificacions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscripcion_id')->constrained('inscripcion_produccions')->cascadeOnDelete();
            $table->foreignId('periodo_evaluacion_id')->constrained('periodos_evaluacions')->cascadeOnDelete();
            $table->decimal('valor', 5, 2);
            $table->text('observacion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calificacions');
    }
};

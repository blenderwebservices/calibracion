<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guias_equipos', function (Blueprint $table) {
            $table->id();
            $table->string('marca', 80);
            $table->string('modelo', 80);
            $table->string('titulo', 160);
            $table->string('codigo_acceso', 60)->nullable(); // PIN / Clave de menú técnico
            $table->string('flujo_recomendado_lpm', 40)->nullable(); // Ej: 0.5 L/min
            $table->unsignedSmallInteger('tiempo_estabilizacion_seg')->nullable(); // Ej: 60
            $table->json('pasos_modo_mantenimiento')->nullable(); // Lista ordenada de pasos
            $table->json('pasos_calibracion')->nullable(); // Pasos ajuste Cero / Span
            $table->text('advertencias')->nullable();
            $table->text('manual_url')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['marca', 'modelo']);
        });

        Schema::table('equipos', function (Blueprint $table) {
            $table->foreignId('guia_equipo_id')->nullable()->after('tipo_equipo')->constrained('guias_equipos')->nullOnDelete();
            $table->string('codigo_acceso_personalizado', 60)->nullable()->after('guia_equipo_id');
            $table->text('instrucciones_mantenimiento')->nullable()->after('codigo_acceso_personalizado');
            $table->text('manual_url')->nullable()->after('instrucciones_mantenimiento');
        });
    }

    public function down(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('guia_equipo_id');
            $table->dropColumn(['codigo_acceso_personalizado', 'instrucciones_mantenimiento', 'manual_url']);
        });

        Schema::dropIfExists('guias_equipos');
    }
};

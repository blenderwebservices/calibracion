<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. CLIENTES (Migración BD1)
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_cliente', 30)->nullable()->unique();
            $table->string('razon_social', 255);
            $table->string('rfc', 20)->nullable()->index();
            $table->string('calle_numero', 255)->nullable();
            $table->string('colonia', 150)->nullable();
            $table->string('municipio_delegacion', 150)->nullable();
            $table->string('estado', 100)->nullable();
            $table->string('codigo_postal', 15)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // 2. CONTACTOS DE CLIENTE (Migración BD2)
        Schema::create('contactos_cliente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('nombre', 150);
            $table->string('telefono', 60)->nullable();
            $table->string('celular', 60)->nullable();
            $table->string('email', 150)->nullable()->index();
            $table->boolean('es_principal')->default(false);
            $table->timestamps();
        });

        // 3. PADRÓN DE EQUIPOS DETECTORES
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('descripcion', 120)->default('Detector multigas');
            $table->string('marca', 80);
            $table->string('modelo', 80);
            $table->string('numero_serie', 80);
            $table->string('id_interno_cliente', 80)->nullable();
            $table->string('tipo_equipo', 20)->default('PORTATIL'); // PORTATIL | FIJO
            $table->timestamps();

            $table->unique(['marca', 'modelo', 'numero_serie']);
        });

        // 4. CONFIGURACIÓN DE SENSORES POR EQUIPO
        Schema::create('equipo_sensores_config', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos')->cascadeOnDelete();
            $table->unsignedSmallInteger('orden_canal')->default(1);
            $table->string('nombre_sensor', 50); // Ej: EX %VOL, O₂, H₂S, CO, EX ppm
            $table->string('analito', 80)->nullable(); // Ej: CH4 (Metano)
            $table->string('unidad_lectura_equipo', 30); // %LEL, %VOL, ppm
            $table->string('unidad_si', 30); // cmol·mol⁻¹, µmol·mol⁻¹
            $table->decimal('resolucion', 10, 4)->default(1.0);
            $table->unsignedSmallInteger('decimales_reporte')->default(0);
            $table->boolean('tiene_conversion_lel')->default(false);
            $table->decimal('factor_conversion', 14, 10)->default(1.0);
            $table->boolean('usar_factor_student')->default(false);
            $table->timestamps();
        });

        // 5. CATÁLOGO DE CILINDROS MRC (Gases Patrón)
        Schema::create('cilindros_mrc', function (Blueprint $table) {
            $table->id();
            $table->string('marca', 80); // LINDE
            $table->string('numero_lote', 60); // L-605162
            $table->date('fecha_caducidad');
            $table->string('trazabilidad', 100)->default('CENAM');
            $table->text('certificado_mrc_url')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['marca', 'numero_lote']);
        });

        // 6. COMPONENTES / ANALITOS DE CADA CILINDRO MRC
        Schema::create('mrc_componentes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cilindro_mrc_id')->constrained('cilindros_mrc')->cascadeOnDelete();
            $table->string('gas_analito', 80); // Ej: CH4 (Metano)
            $table->string('analito_key', 30)->nullable(); // EX_VOL, O2, H2S, CO, EX_VOL_HIGH, EX_PPM
            $table->string('unidad_si', 30); // cmol·mol⁻¹, µmol·mol⁻¹
            $table->decimal('valor_certificado', 14, 6);
            $table->decimal('incertidumbre_expandida', 14, 6);
            $table->decimal('factor_k', 5, 2)->default(2.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mrc_componentes');
        Schema::dropIfExists('cilindros_mrc');
        Schema::dropIfExists('equipo_sensores_config');
        Schema::dropIfExists('equipos');
        Schema::dropIfExists('contactos_cliente');
        Schema::dropIfExists('clientes');
    }
};

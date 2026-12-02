<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 7. ÓRDENES DE SERVICIO Y REVISIÓN DE CAPACIDAD FA71.1_0 (1_App)
        Schema::create('ordenes_servicio', function (Blueprint $table) {
            $table->id();
            $table->string('folio_certificado', 30)->unique(); // Ej: 26-0477
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->foreignId('contacto_id')->nullable()->constrained('contactos_cliente')->nullOnDelete();
            $table->foreignId('equipo_id')->constrained('equipos');
            $table->string('estatus', 30)->default('SOLICITUD')->index();
            // SOLICITUD, RECEPCIONADO, EN_DIAGNOSTICO, COTIZADO, APROBADO_CALIBRACION, EN_REVISION, CERTIFICADO_EMITIDO, RECHAZADO, ENTREGADO
            $table->date('fecha_solicitud')->nullable();
            $table->string('condicion_pago', 20)->default('CREDITO'); // CONTADO | CREDITO | ANTICIPO
            $table->string('magnitud_medir', 120)->default('Fracción de cantidad de sustancia');
            $table->string('metodo_solicitado', 180)->default('Método de comparación directa con MRC (CEM QU-012)');
            $table->string('alcance_requerido', 255)->nullable();
            $table->string('incertidumbre_requerida', 255)->nullable();

            // Verificación de capacidad del laboratorio (ISO/IEC 17025 §7.1)
            $table->boolean('cap_metodo')->default(true);
            $table->boolean('cap_equipo')->default(true);
            $table->boolean('cap_personal')->default(true);
            $table->boolean('cap_tiempo')->default(true);
            $table->date('nueva_fecha_propuesta')->nullable();
            $table->boolean('requiere_subcontratacion')->default(false);
            $table->text('detalle_subcontratacion')->nullable();
            $table->boolean('existen_desviaciones')->default(false);
            $table->text('detalle_desviaciones')->nullable();
            $table->boolean('metodo_apropiado')->default(true);
            $table->text('observaciones_capacidad')->nullable();
            $table->boolean('es_capaz')->nullable();
            $table->boolean('servicio_aprobado')->nullable();
            $table->foreignId('aprobado_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_aprobacion_solicitud')->nullable();
            $table->timestamps();
        });

        // 8. CHECKLIST DE ENTRADA FM74.1_0 (2_Chk)
        Schema::create('checklists_recepcion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->unique()->constrained('ordenes_servicio')->cascadeOnDelete();
            $table->string('metodo_recepcion', 30)->default('ENTREGA_PERSONAL'); // ENTREGA_PERSONAL | PAQUETERIA
            $table->string('paqueteria_nombre', 100)->nullable();
            $table->string('numero_guia', 100)->nullable();
            $table->date('fecha_recepcion');
            $table->date('fecha_estimada_termino');
            $table->date('fecha_limite_resguardo');
            $table->string('ubicacion_almacen', 100)->nullable();
            $table->foreignId('recibido_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('recibido_por_nombre', 120)->nullable();

            // Accesorios recibidos
            $table->boolean('incluye_cargador')->default(false);
            $table->boolean('incluye_baterias')->default(false);
            $table->boolean('incluye_accesorios_cal')->default(false);
            $table->boolean('incluye_certificado_anterior')->default(false);
            $table->boolean('incluye_documentacion')->default(false);

            // Integridad física
            $table->boolean('calibracion_vencida')->default(true);
            $table->boolean('tornillos_completos')->default(true);
            $table->boolean('buen_estado_carcasa')->default(true);
            $table->boolean('equipo_enciende')->default(true);
            $table->boolean('buen_estado_pantalla')->default(true);
            $table->text('observaciones_recepcion')->nullable();

            $table->foreignId('elaborado_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('aprobado_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 9. EVIDENCIAS FOTOGRÁFICAS DEL CHECKLIST
        Schema::create('evidencias_fotograficas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checklist_id')->constrained('checklists_recepcion')->cascadeOnDelete();
            $table->text('archivo_url');
            $table->string('descripcion', 255)->nullable();
            $table->timestamps();
        });

        // 10. COTIZACIONES FA71.2_0 (4_Cot)
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->constrained('ordenes_servicio')->cascadeOnDelete();
            $table->string('numero_cotizacion', 40)->unique();
            $table->date('fecha_emision');
            $table->json('partidas')->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('iva', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->string('estatus', 20)->default('PENDIENTE'); // PENDIENTE | APROBADA | RECHAZADA
            $table->text('notas')->nullable();
            $table->text('pdf_url')->nullable();
            $table->foreignId('creado_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 11. SESIÓN DE DIAGNÓSTICO (FM74.2_0) + CALIBRACIÓN (FM72.1_1)
        Schema::create('sesiones_calibracion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->unique()->constrained('ordenes_servicio')->cascadeOnDelete();
            $table->date('fecha_diagnostico');
            $table->date('fecha_calibracion');

            // Condiciones ambientales iniciales y finales
            $table->decimal('temp_inicial_c', 5, 2)->default(20.00);
            $table->decimal('humedad_inicial_pct', 5, 2)->default(50.00);
            $table->decimal('presion_inicial_hpa', 6, 2)->default(785.00);
            $table->decimal('temp_final_c', 5, 2)->default(20.00);
            $table->decimal('humedad_final_pct', 5, 2)->default(50.00);
            $table->decimal('presion_final_hpa', 6, 2)->default(785.00);

            // Medidas correctivas (Diagnóstico)
            $table->boolean('requiere_correccion_externa')->default(false);
            $table->boolean('requiere_correccion_interna')->default(false);
            $table->text('observaciones_diagnostico')->nullable();

            // Control de bloqueo y firmas técnicas
            $table->boolean('bloqueada')->default(false);
            $table->foreignId('tecnico_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('gerente_autoriza_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_autorizacion')->nullable();
            $table->timestamps();
        });

        // 12. MEDICIONES POR CANAL Y PRESUPUESTO GUM
        Schema::create('mediciones_canal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_id')->constrained('sesiones_calibracion')->cascadeOnDelete();
            $table->foreignId('sensor_config_id')->constrained('equipo_sensores_config')->cascadeOnDelete();
            $table->foreignId('mrc_componente_id')->constrained('mrc_componentes');

            // Diagnóstico (As-Found)
            $table->decimal('lectura_diagnostico_cruda', 14, 6)->default(0);
            $table->decimal('lectura_diagnostico_si', 14, 6)->default(0);
            $table->decimal('error_inicial', 14, 6)->default(0);

            // Calibración (3 repeticiones)
            $table->decimal('l1_cruda', 14, 6)->default(0);
            $table->decimal('l2_cruda', 14, 6)->default(0);
            $table->decimal('l3_cruda', 14, 6)->default(0);
            $table->decimal('l1_si', 14, 6)->default(0);
            $table->decimal('l2_si', 14, 6)->default(0);
            $table->decimal('l3_si', 14, 6)->default(0);
            $table->decimal('lectura_promedio_lp', 14, 6)->default(0);
            $table->decimal('error_promedio', 14, 6)->default(0);

            // Resultados GUM (JCGM 100:2008)
            $table->decimal('u_mrc', 14, 8)->default(0);
            $table->decimal('u_repetibilidad', 14, 8)->default(0);
            $table->decimal('u_resolucion', 14, 8)->default(0);
            $table->decimal('contribucion_mrc_pct', 6, 2)->default(0);
            $table->decimal('contribucion_rep_pct', 6, 2)->default(0);
            $table->decimal('contribucion_res_pct', 6, 2)->default(0);
            $table->decimal('incertidumbre_combinada_uc', 14, 8)->default(0);
            $table->decimal('factor_k', 5, 2)->default(2.00);
            $table->decimal('incertidumbre_expandida_u', 14, 8)->default(0);
            $table->timestamps();
        });

        // 13. CERTIFICADOS EMITIDOS FM78.1_0 (6_Cert)
        Schema::create('certificados_emitidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->unique()->constrained('ordenes_servicio')->cascadeOnDelete();
            $table->string('folio_certificado', 30)->unique();
            $table->date('fecha_emision');
            $table->date('fecha_proxima_sugerida');
            $table->string('hash_sha256', 64);
            $table->uuid('codigo_qr_token')->unique();
            $table->text('pdf_final_url')->nullable();
            $table->foreignId('emitido_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('emitido_en')->useCurrent();
            $table->timestamps();
        });

        // 14. BITÁCORA INMUTABLE DE AUDITORÍA ISO/IEC 17025
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('tabla_afectada', 60)->index();
            $table->unsignedBigInteger('registro_id')->index();
            $table->string('accion', 30); // INSERT, UPDATE, DELETE, APPROVE, LOCK, EMIT, ETL_IMPORT
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('datos_anteriores')->nullable();
            $table->json('datos_nuevos')->nullable();
            $table->timestamp('fecha_evento')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('certificados_emitidos');
        Schema::dropIfExists('mediciones_canal');
        Schema::dropIfExists('sesiones_calibracion');
        Schema::dropIfExists('cotizaciones');
        Schema::dropIfExists('evidencias_fotograficas');
        Schema::dropIfExists('checklists_recepcion');
        Schema::dropIfExists('ordenes_servicio');
    }
};

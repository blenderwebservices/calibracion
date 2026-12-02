<?php

namespace Database\Seeders;

use App\Models\ChecklistRecepcion;
use App\Models\CilindroMrc;
use App\Models\Cliente;
use App\Models\ContactoCliente;
use App\Models\Cotizacion;
use App\Models\Equipo;
use App\Models\EquipoSensorConfig;
use App\Models\MedicionCanal;
use App\Models\MrcComponente;
use App\Models\OrdenServicio;
use App\Models\SesionCalibracion;
use App\Models\User;
use App\Services\AuditLoggerService;
use App\Services\CertificateService;
use App\Services\GumCalculatorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LimsEnjoySafetySeeder extends Seeder
{
    public function run(): void
    {
        $gum = app(GumCalculatorService::class);
        $certService = app(CertificateService::class);
        $audit = app(AuditLoggerService::class);

        // 1. USUARIOS Y ROLES DEL LABORATORIO
        $admin = User::updateOrCreate(
            ['email' => 'admin@enjoysafety.com.mx'],
            [
                'name' => 'Administrador LIMS',
                'password' => Hash::make('password'),
                'puesto' => 'Administrador del Sistema',
                'rol' => 'ADMIN',
                'activo' => true,
            ]
        );

        $gerente = User::updateOrCreate(
            ['email' => 'mbarrera@enjoysafety.com.mx'],
            [
                'name' => 'Ing. Miguel Barrera',
                'password' => Hash::make('password'),
                'puesto' => 'Gerente Técnico',
                'rol' => 'GERENTE_TECNICO',
                'activo' => true,
            ]
        );

        $tecnico = User::updateOrCreate(
            ['email' => 'lchavez@enjoysafety.com.mx'],
            [
                'name' => 'Luis A. Chávez Almazán',
                'password' => Hash::make('password'),
                'puesto' => 'Técnico en Calibración',
                'rol' => 'TECNICO',
                'activo' => true,
            ]
        );

        $supervisor = User::updateOrCreate(
            ['email' => 'supervisor@enjoysafety.com.mx'],
            [
                'name' => 'A.S.O. — Supervisión Técnica',
                'password' => Hash::make('password'),
                'puesto' => 'Supervisor de Laboratorio',
                'rol' => 'SUPERVISOR',
                'activo' => true,
            ]
        );

        $recepcion = User::updateOrCreate(
            ['email' => 'recepcion@enjoysafety.com.mx'],
            [
                'name' => 'Diana Esteves',
                'password' => Hash::make('password'),
                'puesto' => 'Recepción / Atención a Clientes',
                'rol' => 'RECEPCION',
                'activo' => true,
            ]
        );

        $ventas = User::updateOrCreate(
            ['email' => 'ventas@enjoysafety.com.mx'],
            [
                'name' => 'Alejandra Morales',
                'password' => Hash::make('password'),
                'puesto' => 'Ejecutivo Comercial / Ventas',
                'rol' => 'VENTAS',
                'activo' => true,
            ]
        );

        // 2. CATÁLOGO DE CILINDROS MRC (LINDE / CENAM)
        $cilindroMulti = CilindroMrc::updateOrCreate(
            ['marca' => 'LINDE', 'numero_lote' => 'L-605162'],
            [
                'fecha_caducidad' => '2027-05-19',
                'trazabilidad' => 'CENAM',
                'activo' => true,
            ]
        );

        $mrcCh4Low = MrcComponente::updateOrCreate(
            ['cilindro_mrc_id' => $cilindroMulti->id, 'analito_key' => 'EX_VOL'],
            [
                'gas_analito' => 'CH4 (Metano)',
                'unidad_si' => 'cmol·mol⁻¹',
                'valor_certificado' => 2.53,
                'incertidumbre_expandida' => 0.05,
                'factor_k' => 2.00,
            ]
        );

        $mrcO2 = MrcComponente::updateOrCreate(
            ['cilindro_mrc_id' => $cilindroMulti->id, 'analito_key' => 'O2'],
            [
                'gas_analito' => 'O2 (Oxígeno)',
                'unidad_si' => 'cmol·mol⁻¹',
                'valor_certificado' => 18.17,
                'incertidumbre_expandida' => 0.36,
                'factor_k' => 2.00,
            ]
        );

        $mrcH2s = MrcComponente::updateOrCreate(
            ['cilindro_mrc_id' => $cilindroMulti->id, 'analito_key' => 'H2S'],
            [
                'gas_analito' => 'H2S (Ácido Sulfhídrico)',
                'unidad_si' => 'µmol·mol⁻¹',
                'valor_certificado' => 27.24,
                'incertidumbre_expandida' => 0.54,
                'factor_k' => 2.00,
            ]
        );

        $mrcCo = MrcComponente::updateOrCreate(
            ['cilindro_mrc_id' => $cilindroMulti->id, 'analito_key' => 'CO'],
            [
                'gas_analito' => 'CO (Monóxido de Carbono)',
                'unidad_si' => 'µmol·mol⁻¹',
                'valor_certificado' => 104.10,
                'incertidumbre_expandida' => 2.00,
                'factor_k' => 2.00,
            ]
        );

        $cilindroCh4High = CilindroMrc::updateOrCreate(
            ['marca' => 'LINDE', 'numero_lote' => 'L407183'],
            [
                'fecha_caducidad' => '2028-02-20',
                'trazabilidad' => 'CENAM',
                'activo' => true,
            ]
        );

        $mrcCh4High = MrcComponente::updateOrCreate(
            ['cilindro_mrc_id' => $cilindroCh4High->id, 'analito_key' => 'EX_VOL_HIGH'],
            [
                'gas_analito' => 'CH4 Alta (99.9% VOL)',
                'unidad_si' => 'cmol·mol⁻¹',
                'valor_certificado' => 99.90,
                'incertidumbre_expandida' => 2.00,
                'factor_k' => 2.00,
            ]
        );

        $cilindroCh4Ppm = CilindroMrc::updateOrCreate(
            ['marca' => 'LINDE', 'numero_lote' => 'L-D410064'],
            [
                'fecha_caducidad' => '2027-11-30',
                'trazabilidad' => 'CENAM',
                'activo' => true,
            ]
        );

        $mrcCh4Ppm = MrcComponente::updateOrCreate(
            ['cilindro_mrc_id' => $cilindroCh4Ppm->id, 'analito_key' => 'EX_PPM'],
            [
                'gas_analito' => 'CH4 Trazas (792 ppm)',
                'unidad_si' => 'µmol·mol⁻¹',
                'valor_certificado' => 792.00,
                'incertidumbre_expandida' => 2.00,
                'factor_k' => 2.00,
            ]
        );

        // Cilindro por vencer (< 20 días) para probar alerta amarilla en dashboard y selector
        $cilindroPorVencer = CilindroMrc::updateOrCreate(
            ['marca' => 'LINDE', 'numero_lote' => 'L-598410-WARN'],
            [
                'fecha_caducidad' => now()->addDays(18)->toDateString(),
                'trazabilidad' => 'CENAM',
                'activo' => true,
            ]
        );

        MrcComponente::updateOrCreate(
            ['cilindro_mrc_id' => $cilindroPorVencer->id, 'analito_key' => 'CO_WARN'],
            [
                'gas_analito' => 'CO (Próximo a vencer - Alerta)',
                'unidad_si' => 'µmol·mol⁻¹',
                'valor_certificado' => 100.00,
                'incertidumbre_expandida' => 2.00,
                'factor_k' => 2.00,
            ]
        );

        // Cilindro CADUCADO para demostrar bloqueo normativo obligatorio ISO 17025
        $cilindroVencido = CilindroMrc::updateOrCreate(
            ['marca' => 'LINDE', 'numero_lote' => 'L-490112-EXP'],
            [
                'fecha_caducidad' => '2025-10-01',
                'trazabilidad' => 'CENAM',
                'activo' => true,
            ]
        );

        MrcComponente::updateOrCreate(
            ['cilindro_mrc_id' => $cilindroVencido->id, 'analito_key' => 'EX_VOL_EXP'],
            [
                'gas_analito' => 'CH4 (Cilindro Caducado - Demo Bloqueo)',
                'unidad_si' => 'cmol·mol⁻¹',
                'valor_certificado' => 2.50,
                'incertidumbre_expandida' => 0.05,
                'factor_k' => 2.00,
            ]
        );

        // 3. CLIENTES Y CONTACTOS (MUESTRA REAL AUDITADA DE BD1 Y BD2)
        $tcem = Cliente::updateOrCreate(
            ['numero_cliente' => '1764'],
            [
                'razon_social' => 'TCEM TECHNICAL SERVICES COMPANY, S.A. DE C.V.',
                'rfc' => 'TSE0509073MA',
                'calle_numero' => 'Miguel de Cervantes Saavedra 301',
                'colonia' => 'Granada',
                'municipio_delegacion' => 'Miguel Hidalgo',
                'estado' => 'Ciudad de México',
                'codigo_postal' => '11520',
                'activo' => true,
            ]
        );

        $gustavo = ContactoCliente::updateOrCreate(
            ['cliente_id' => $tcem->id, 'email' => 'gustavo_perez_urbano@tcenergy.com'],
            [
                'nombre' => 'Gustavo Perez',
                'telefono' => '55 5208 4410',
                'celular' => '55 4389 1120',
                'es_principal' => true,
            ]
        );

        $bachoco = Cliente::updateOrCreate(
            ['numero_cliente' => '1754'],
            [
                'razon_social' => 'INDUSTRIAS BACHOCO, S.A.B. DE C.V.',
                'rfc' => 'BAC800208B25',
                'calle_numero' => 'Av. Tecnológico 401',
                'colonia' => 'Ciudad Industrial',
                'municipio_delegacion' => 'Celaya',
                'estado' => 'Guanajuato',
                'codigo_postal' => '38010',
                'activo' => true,
            ]
        );

        $roberto = ContactoCliente::updateOrCreate(
            ['cliente_id' => $bachoco->id, 'email' => 'roberto.mendez@bachoco.net'],
            [
                'nombre' => 'Ing. Roberto Carlos Méndez',
                'telefono' => '461 618 3500',
                'celular' => '461 129 8841',
                'es_principal' => true,
            ]
        );

        $engie = Cliente::updateOrCreate(
            ['numero_cliente' => '1489'],
            [
                'razon_social' => 'ENGIE MÉXICO, S.A. DE C.V.',
                'rfc' => 'EME980312PL4',
                'calle_numero' => 'Blvd. Manuel Ávila Camacho 36',
                'colonia' => 'Lomas de Chapultepec',
                'municipio_delegacion' => 'Miguel Hidalgo',
                'estado' => 'Ciudad de México',
                'codigo_postal' => '11000',
                'activo' => true,
            ]
        );

        $carlos = ContactoCliente::updateOrCreate(
            ['cliente_id' => $engie->id, 'email' => 'cdominguez@engie.com'],
            [
                'nombre' => 'Carlos Alberto Domínguez',
                'telefono' => '55 5284 4000',
                'celular' => '55 3901 7723',
                'es_principal' => true,
            ]
        );

        $infra = Cliente::updateOrCreate(
            ['numero_cliente' => '1620'],
            [
                'razon_social' => 'GRUPO INFRA, S.A. DE C.V.',
                'rfc' => 'GIN8807152M0',
                'calle_numero' => 'Félix Guzmán 16',
                'colonia' => 'El Parque',
                'municipio_delegacion' => 'Naucalpan',
                'estado' => 'Estado de México',
                'codigo_postal' => '53398',
                'activo' => true,
            ]
        );

        ContactoCliente::updateOrCreate(
            ['cliente_id' => $infra->id, 'email' => 'jestrada@infra.com.mx'],
            [
                'nombre' => 'Jorge Luis Estrada',
                'telefono' => '55 5329 3000',
                'celular' => '55 4180 9910',
                'es_principal' => true,
            ]
        );

        // =========================================================================
        // 4. EXPEDIENTE REAL PRECARGADO: FOLIO 26-0477 (TCEM / GMI GS700 / 724295)
        // =========================================================================
        $gs700 = Equipo::updateOrCreate(
            ['marca' => 'GMI', 'modelo' => 'GS700', 'numero_serie' => '724295'],
            [
                'cliente_id' => $tcem->id,
                'descripcion' => 'Detector multigas',
                'id_interno_cliente' => 'TCEM-DET-014',
                'tipo_equipo' => 'PORTATIL',
            ]
        );

        $sensoresDef = [
            [
                'orden_canal' => 1,
                'nombre_sensor' => 'EX %VOL',
                'analito' => 'CH4 (Metano)',
                'unidad_lectura_equipo' => '%LEL',
                'unidad_si' => 'cmol·mol⁻¹',
                'resolucion' => 1.0,
                'decimales_reporte' => 3,
                'tiene_conversion_lel' => true,
                'factor_conversion' => 2.516 / 50.36, // 0.0499602859... exacto de hoja 5_DatosC
                'usar_factor_student' => true, // f_t = 1.32 como en celda C27
                'mrc' => $mrcCh4Low,
                'diag' => 51.0,
                'l1' => 52.0,
                'l2' => 53.0,
                'l3' => 52.0,
            ],
            [
                'orden_canal' => 2,
                'nombre_sensor' => 'O₂',
                'analito' => 'O2 (Oxígeno)',
                'unidad_lectura_equipo' => '%VOL',
                'unidad_si' => 'cmol·mol⁻¹',
                'resolucion' => 0.1,
                'decimales_reporte' => 1,
                'tiene_conversion_lel' => false,
                'factor_conversion' => 1.0,
                'usar_factor_student' => false,
                'mrc' => $mrcO2,
                'diag' => 17.8,
                'l1' => 18.0,
                'l2' => 18.1,
                'l3' => 18.1,
            ],
            [
                'orden_canal' => 3,
                'nombre_sensor' => 'H₂S',
                'analito' => 'H2S (Ácido Sulfhídrico)',
                'unidad_lectura_equipo' => 'ppm',
                'unidad_si' => 'µmol·mol⁻¹',
                'resolucion' => 1.0,
                'decimales_reporte' => 0,
                'tiene_conversion_lel' => false,
                'factor_conversion' => 1.0,
                'usar_factor_student' => false,
                'mrc' => $mrcH2s,
                'diag' => 28.0,
                'l1' => 26.0,
                'l2' => 28.0,
                'l3' => 27.0,
            ],
            [
                'orden_canal' => 4,
                'nombre_sensor' => 'CO',
                'analito' => 'CO (Monóxido de Carbono)',
                'unidad_lectura_equipo' => 'ppm',
                'unidad_si' => 'µmol·mol⁻¹',
                'resolucion' => 1.0,
                'decimales_reporte' => 0,
                'tiene_conversion_lel' => false,
                'factor_conversion' => 1.0,
                'usar_factor_student' => false,
                'mrc' => $mrcCo,
                'diag' => 103.0,
                'l1' => 104.0,
                'l2' => 103.0,
                'l3' => 105.0,
            ],
            [
                'orden_canal' => 5,
                'nombre_sensor' => 'EX %VOL (Alto)',
                'analito' => 'CH4 Alta (99.9% VOL)',
                'unidad_lectura_equipo' => '%VOL',
                'unidad_si' => 'cmol·mol⁻¹',
                'resolucion' => 1.0,
                'decimales_reporte' => 0,
                'tiene_conversion_lel' => false,
                'factor_conversion' => 1.0,
                'usar_factor_student' => false,
                'mrc' => $mrcCh4High,
                'diag' => 99.0,
                'l1' => 99.0,
                'l2' => 100.0,
                'l3' => 100.0,
            ],
            [
                'orden_canal' => 6,
                'nombre_sensor' => 'EX ppm',
                'analito' => 'CH4 Trazas (792 ppm)',
                'unidad_lectura_equipo' => 'ppm',
                'unidad_si' => 'µmol·mol⁻¹',
                'resolucion' => 1.0,
                'decimales_reporte' => 0,
                'tiene_conversion_lel' => false,
                'factor_conversion' => 1.0,
                'usar_factor_student' => false,
                'mrc' => $mrcCh4Ppm,
                'diag' => 787.0,
                'l1' => 792.0,
                'l2' => 793.0,
                'l3' => 790.0,
            ],
        ];

        $orden260477 = OrdenServicio::updateOrCreate(
            ['folio_certificado' => '26-0477'],
            [
                'cliente_id' => $tcem->id,
                'contacto_id' => $gustavo->id,
                'equipo_id' => $gs700->id,
                'estatus' => 'CERTIFICADO_EMITIDO',
                'fecha_solicitud' => '2026-12-01',
                'condicion_pago' => 'CREDITO',
                'magnitud_medir' => 'Fracción de cantidad de sustancia',
                'metodo_solicitado' => 'Método de comparación directa con MRC (CEM QU-012)',
                'alcance_requerido' => '0 - 100 %LEL / 0 - 25% O2 / 0 - 100 ppm H2S / 0 - 500 ppm CO',
                'incertidumbre_requerida' => 'Conforme a capacidad de acreditación EMA',
                'cap_metodo' => true,
                'cap_equipo' => true,
                'cap_personal' => true,
                'cap_tiempo' => true,
                'requiere_subcontratacion' => false,
                'existen_desviaciones' => false,
                'metodo_apropiado' => true,
                'observaciones_capacidad' => 'Se considera que el Laboratorio Enjoy Safety es capaz; cuenta con MRC trazables a CENAM y personal signatario autorizado.',
                'es_capaz' => true,
                'servicio_aprobado' => true,
                'aprobado_por_id' => $gerente->id,
                'fecha_aprobacion_solicitud' => '2026-12-01 10:15:00',
            ]
        );

        ChecklistRecepcion::updateOrCreate(
            ['orden_id' => $orden260477->id],
            [
                'metodo_recepcion' => 'ENTREGA_PERSONAL',
                'paqueteria_nombre' => 'Entrega Personal',
                'numero_guia' => null,
                'fecha_recepcion' => '2026-12-01',
                'fecha_estimada_termino' => '2026-12-08',
                'fecha_limite_resguardo' => '2028-12-01',
                'ubicacion_almacen' => 'Anaquel B-04 (Mesa Gases)',
                'recibido_por_id' => $recepcion->id,
                'recibido_por_nombre' => 'Diana Esteves',
                'incluye_cargador' => false,
                'incluye_baterias' => false,
                'incluye_accesorios_cal' => false,
                'incluye_certificado_anterior' => false,
                'incluye_documentacion' => false,
                'calibracion_vencida' => true,
                'tornillos_completos' => true,
                'buen_estado_carcasa' => true,
                'equipo_enciende' => true,
                'buen_estado_pantalla' => true,
                'observaciones_recepcion' => 'Equipo ingresa con carga de batería al 85%, bomba de muestreo operando correctamente.',
                'elaborado_por_id' => $tecnico->id,
                'aprobado_por_id' => $gerente->id,
            ]
        );

        $cot = Cotizacion::updateOrCreate(
            ['numero_cotizacion' => 'COT-2026-0489'],
            [
                'orden_id' => $orden260477->id,
                'fecha_emision' => '2026-12-01',
                'partidas' => [
                    [
                        'id' => 1,
                        'concepto' => 'Servicio de Calibración Acreditada Detector Multigas (Hasta 4 sensores)',
                        'cantidad' => 1,
                        'precioUnitario' => 3450.00,
                    ],
                    [
                        'id' => 2,
                        'concepto' => 'Calibración Punto Adicional Alto Alcance / Trazas CH4 (GS700)',
                        'cantidad' => 2,
                        'precioUnitario' => 650.00,
                    ],
                ],
                'estatus' => 'APROBADA',
                'creado_por_id' => $ventas->id,
            ]
        );
        $cot->recalcularTotales();
        $cot->save();

        $sesion = SesionCalibracion::updateOrCreate(
            ['orden_id' => $orden260477->id],
            [
                'fecha_diagnostico' => '2026-12-01',
                'fecha_calibracion' => '2026-12-01',
                'temp_inicial_c' => 17.9,
                'humedad_inicial_pct' => 60.0,
                'presion_inicial_hpa' => 785.0,
                'temp_final_c' => 17.9,
                'humedad_final_pct' => 59.4,
                'presion_final_hpa' => 785.0,
                'requiere_correccion_externa' => false,
                'requiere_correccion_interna' => false,
                'observaciones_diagnostico' => 'Sensores responden dentro de tolerancia de ajuste; se procede a calibración directa sin reemplazo de celdas.',
                'bloqueada' => false, // Permitir demostración interactiva inmediata en el frontend
                'tecnico_id' => $tecnico->id,
                'supervisor_id' => $supervisor->id,
                'gerente_autoriza_id' => $gerente->id,
            ]
        );

        foreach ($sensoresDef as $sd) {
            $sensor = EquipoSensorConfig::updateOrCreate(
                ['equipo_id' => $gs700->id, 'orden_canal' => $sd['orden_canal']],
                [
                    'nombre_sensor' => $sd['nombre_sensor'],
                    'analito' => $sd['analito'],
                    'unidad_lectura_equipo' => $sd['unidad_lectura_equipo'],
                    'unidad_si' => $sd['unidad_si'],
                    'resolucion' => $sd['resolucion'],
                    'decimales_reporte' => $sd['decimales_reporte'],
                    'tiene_conversion_lel' => $sd['tiene_conversion_lel'],
                    'factor_conversion' => $sd['factor_conversion'],
                    'usar_factor_student' => $sd['usar_factor_student'],
                ]
            );

            $medicion = MedicionCanal::firstOrNew([
                'sesion_id' => $sesion->id,
                'sensor_config_id' => $sensor->id,
            ]);

            $medicion->mrc_componente_id = $sd['mrc']->id;
            $medicion->lectura_diagnostico_cruda = $sd['diag'];
            $medicion->l1_cruda = $sd['l1'];
            $medicion->l2_cruda = $sd['l2'];
            $medicion->l3_cruda = $sd['l3'];
            $gum->hydrateMedicion($medicion, $sensor, $sd['mrc']);
            $medicion->save();
        }

        // Emitir certificado oficial con hash SHA-256 y QR para 26-0477 y luego mantener desbloqueada para demo interactiva
        $certService->emitForOrder($orden260477, $gerente);
        $sesion->update(['bloqueada' => false]);

        // =========================================================================
        // 5. EXPEDIENTE ADICIONAL 2: FOLIO 26-0478 (BACHOCO / MSA Altair 4XR)
        // =========================================================================
        $msa = Equipo::updateOrCreate(
            ['marca' => 'MSA', 'modelo' => 'ALTAIR 4XR', 'numero_serie' => 'A4X-882410'],
            [
                'cliente_id' => $bachoco->id,
                'descripcion' => 'Detector multigas portátil 4 gases',
                'id_interno_cliente' => 'BACH-SEG-09',
                'tipo_equipo' => 'PORTATIL',
            ]
        );

        $orden260478 = OrdenServicio::updateOrCreate(
            ['folio_certificado' => '26-0478'],
            [
                'cliente_id' => $bachoco->id,
                'contacto_id' => $roberto->id,
                'equipo_id' => $msa->id,
                'estatus' => 'EN_DIAGNOSTICO',
                'fecha_solicitud' => '2026-12-01',
                'condicion_pago' => 'CONTADO',
                'magnitud_medir' => 'Fracción de cantidad de sustancia',
                'metodo_solicitado' => 'Método de comparación directa con MRC (CEM QU-012)',
                'alcance_requerido' => '0 - 100 %LEL / 0 - 25% O2 / 0 - 100 ppm H2S / 0 - 500 ppm CO',
                'cap_metodo' => true,
                'cap_equipo' => true,
                'cap_personal' => true,
                'cap_tiempo' => true,
                'metodo_apropiado' => true,
                'es_capaz' => true,
                'servicio_aprobado' => true,
                'aprobado_por_id' => $gerente->id,
                'fecha_aprobacion_solicitud' => '2026-12-01 14:30:00',
            ]
        );

        ChecklistRecepcion::updateOrCreate(
            ['orden_id' => $orden260478->id],
            [
                'metodo_recepcion' => 'PAQUETERIA',
                'paqueteria_nombre' => 'DHL Express',
                'numero_guia' => '8849201942',
                'fecha_recepcion' => '2026-12-01',
                'fecha_estimada_termino' => '2026-12-08',
                'fecha_limite_resguardo' => '2028-12-01',
                'ubicacion_almacen' => 'Anaquel A-11',
                'recibido_por_id' => $recepcion->id,
                'recibido_por_nombre' => 'Diana Esteves',
                'incluye_cargador' => true,
                'incluye_baterias' => true,
                'incluye_accesorios_cal' => true,
                'incluye_certificado_anterior' => true,
                'incluye_documentacion' => false,
                'calibracion_vencida' => true,
                'tornillos_completos' => true,
                'buen_estado_carcasa' => true,
                'equipo_enciende' => true,
                'buen_estado_pantalla' => true,
                'observaciones_recepcion' => 'Recibido en maletín rígido original con cargador.',
                'elaborado_por_id' => $tecnico->id,
                'aprobado_por_id' => $gerente->id,
            ]
        );

        $cot2 = Cotizacion::updateOrCreate(
            ['numero_cotizacion' => 'COT-2026-0490'],
            [
                'orden_id' => $orden260478->id,
                'fecha_emision' => '2026-12-02',
                'partidas' => [
                    [
                        'id' => 1,
                        'concepto' => 'Calibración Acreditada Detector 4 Gases (LEL/O2/H2S/CO)',
                        'cantidad' => 1,
                        'precioUnitario' => 3450.00,
                    ],
                ],
                'estatus' => 'PENDIENTE',
                'creado_por_id' => $ventas->id,
            ]
        );
        $cot2->recalcularTotales();
        $cot2->save();

        $sesion2 = SesionCalibracion::updateOrCreate(
            ['orden_id' => $orden260478->id],
            [
                'fecha_diagnostico' => '2026-12-02',
                'fecha_calibracion' => '2026-12-02',
                'temp_inicial_c' => 19.5,
                'humedad_inicial_pct' => 54.0,
                'presion_inicial_hpa' => 784.5,
                'temp_final_c' => 19.8,
                'humedad_final_pct' => 53.6,
                'presion_final_hpa' => 784.5,
                'requiere_correccion_externa' => false,
                'requiere_correccion_interna' => false,
                'observaciones_diagnostico' => 'En espera de autorización comercial para concluir calibración.',
                'bloqueada' => false,
                'tecnico_id' => $tecnico->id,
                'supervisor_id' => $supervisor->id,
                'gerente_autoriza_id' => $gerente->id,
            ]
        );

        foreach (array_slice($sensoresDef, 0, 4) as $sd) {
            $sensor = EquipoSensorConfig::updateOrCreate(
                ['equipo_id' => $msa->id, 'orden_canal' => $sd['orden_canal']],
                [
                    'nombre_sensor' => $sd['nombre_sensor'],
                    'analito' => $sd['analito'],
                    'unidad_lectura_equipo' => $sd['unidad_lectura_equipo'],
                    'unidad_si' => $sd['unidad_si'],
                    'resolucion' => $sd['resolucion'],
                    'decimales_reporte' => $sd['decimales_reporte'],
                    'tiene_conversion_lel' => $sd['tiene_conversion_lel'],
                    'factor_conversion' => $sd['factor_conversion'],
                    'usar_factor_student' => $sd['usar_factor_student'],
                ]
            );

            $med = MedicionCanal::firstOrNew([
                'sesion_id' => $sesion2->id,
                'sensor_config_id' => $sensor->id,
            ]);
            $med->mrc_componente_id = $sd['mrc']->id;
            $med->lectura_diagnostico_cruda = $sd['diag'];
            $med->l1_cruda = $sd['l1'];
            $med->l2_cruda = $sd['l2'];
            $med->l3_cruda = $sd['l3'];
            $gum->hydrateMedicion($med, $sensor, $sd['mrc']);
            $med->save();
        }

        // =========================================================================
        // 6. EXPEDIENTE ADICIONAL 3: FOLIO 26-0479 (ENGIE / BW GasAlertMicroClip)
        // =========================================================================
        $bw = Equipo::updateOrCreate(
            ['marca' => 'BW Honeywell', 'modelo' => 'MicroClip X3', 'numero_serie' => 'MCX3-55102'],
            [
                'cliente_id' => $engie->id,
                'descripcion' => 'Detector multigas compacto',
                'id_interno_cliente' => 'ENG-GAS-112',
                'tipo_equipo' => 'PORTATIL',
            ]
        );

        OrdenServicio::updateOrCreate(
            ['folio_certificado' => '26-0479'],
            [
                'cliente_id' => $engie->id,
                'contacto_id' => $carlos->id,
                'equipo_id' => $bw->id,
                'estatus' => 'SOLICITUD',
                'fecha_solicitud' => '2026-12-02',
                'condicion_pago' => 'ANTICIPO',
                'magnitud_medir' => 'Fracción de cantidad de sustancia',
                'metodo_solicitado' => 'Método de comparación directa con MRC (CEM QU-012)',
                'cap_metodo' => true,
                'cap_equipo' => true,
                'cap_personal' => true,
                'cap_tiempo' => true,
                'metodo_apropiado' => true,
                'es_capaz' => null,
                'servicio_aprobado' => null,
            ]
        );

        $this->call([
            GuiaEquipoSeeder::class,
        ]);

        $audit->log(
            tabla: 'ordenes_servicio',
            registroId: $orden260477->id,
            accion: 'SEED_INIT',
            usuarioId: $admin->id,
            datosNuevos: ['folio' => '26-0477', 'nota' => 'Carga inicial del expediente real TCEM / GMI GS700 / 724295']
        );
    }
}

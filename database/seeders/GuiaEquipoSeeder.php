<?php

namespace Database\Seeders;

use App\Models\Equipo;
use App\Models\GuiaEquipo;
use Illuminate\Database\Seeder;

class GuiaEquipoSeeder extends Seeder
{
    public function run(): void
    {
        $guias = [
            [
                'marca' => 'GMI',
                'modelo' => 'GS700',
                'titulo' => 'Guía de Modo Mantenimiento y Calibración — GMI Gasurveyor 700 (GS700)',
                'codigo_acceso' => 'PIN Servicio: 1234 (o llave IR / Menú Técnico)',
                'flujo_recomendado_lpm' => '0.5 L/min (Regulador de demanda)',
                'tiempo_estabilizacion_seg' => 90,
                'pasos_modo_mantenimiento' => [
                    ['paso' => 'Encender el detector en ambiente de aire limpio y esperar a que concluya la prueba de bomba y calentamiento de sensores (~60 s).'],
                    ['paso' => 'Mantener presionados simultáneamente los botones [MENÚ] + [ENTER] durante 3 segundos hasta visualizar la pantalla de acceso técnico.'],
                    ['paso' => 'Ingresar el PIN de servicio (por defecto 1234) usando las flechas ▲/▼ y confirmar con [ENTER].'],
                    ['paso' => 'Seleccionar la opción «MAINTENANCE / SERVICE MENU» para consultar vida útil de celdas, flujo de bomba, bitácora de fallas y opción «FIELD CALIBRATION».'],
                ],
                'pasos_calibracion' => [
                    ['paso' => 'Ejecutar primero «ZERO CAL» con aire cero certificado o ambiente limpio; verificar lectura estable en 0 %LEL, 20.9 %VOL O₂, 0 ppm H₂S y 0 ppm CO.'],
                    ['paso' => 'Conectar el cilindro multigas MRC (ej. LINDE L-605162) mediante regulador de demanda (bomba interna GS700) y seleccionar «SPAN CAL».'],
                    ['paso' => 'Esperar estabilización completa (60–90 s) y registrar las 3 lecturas (L1, L2, L3) por canal.'],
                    ['paso' => 'Para alcances altos de metano (99.9 %VOL y 792 ppm), purgar la línea con aire limpio 60 s entre cada cilindro MRC independiente (L407183 / L-D410064).'],
                ],
                'advertencias' => 'El GMI GS700 utiliza bomba de muestreo integrada: utilice SIEMPRE regulador de flujo a demanda (demand-flow) o válvula de alivio en T para evitar sobrepresión en las celdas electroquímicas e infrarrojas.',
                'manual_url' => 'https://www.teledynegasandflamedetection.com/en/products/portable-gas-detectors/gs700',
                'activo' => true,
            ],
            [
                'marca' => 'MSA',
                'modelo' => 'ALTAIR 4XR',
                'titulo' => 'Guía de Modo Mantenimiento y Calibración — MSA ALTAIR 4XR',
                'codigo_acceso' => 'Menú Setup: Botones ▲ + ▼ simultáneos (PIN: 672)',
                'flujo_recomendado_lpm' => '0.25 L/min',
                'tiempo_estabilizacion_seg' => 60,
                'pasos_modo_mantenimiento' => [
                    ['paso' => 'Encender el ALTAIR 4XR en aire fresco manteniendo el botón central (⏻) hasta completar el autodiagnóstico (FAS / Fresh Air Setup).'],
                    ['paso' => 'Para entrar al Menú de Configuración / Mantenimiento, mantener presionados [▲] y [▼] simultáneamente durante 3 segundos.'],
                    ['paso' => 'Ingresar la contraseña de fábrica «672» (usar ▲/▼ para dígitos y botón central ⏻ para confirmar cada posición).'],
                    ['paso' => 'Navegar entre «CAL OPTIONS», «SENSOR SETUP», «ALARM SETPOINTS» y diagnóstico de sensores XCell.'],
                ],
                'pasos_calibracion' => [
                    ['paso' => 'Desde la pantalla de medición, presionar y sostener el botón [▲] por 3 segundos hasta que parpadee «ZERO» en pantalla; presionar (⏻) para ejecutar Cero.'],
                    ['paso' => 'Al aparecer «SPAN?», colocar la copa de calibración MSA y abrir el regulador de 0.25 L/min del cilindro MRC multigas.'],
                    ['paso' => 'Presionar (⏻) para iniciar ajuste Span; esperar conteo regresivo de 60 s hasta visualizar «SPAN PASS».'],
                    ['paso' => 'Retirar copa de calibración y verificar retorno a línea base antes de tomar las 3 lecturas de verificación metrológica.'],
                ],
                'advertencias' => 'Verificar que el filtro hidrofóbico de la cubierta frontal no presente humedad ni obstrucción por polvo antes de calibrar. No exceder 0.25 L/min en el regulador.',
                'manual_url' => 'https://us.msasafety.com/Portable-Gas-Detection/Multi-Gas/ALTAIR-4XR-Multigas-Detector/p/000080001600001023',
                'activo' => true,
            ],
            [
                'marca' => 'BW Honeywell',
                'modelo' => 'MicroClip X3',
                'titulo' => 'Guía de Modo Mantenimiento y Calibración — BW MicroClip X3',
                'codigo_acceso' => 'Botón único (Secuencia prolongada al encendido / IR Fleet Manager)',
                'flujo_recomendado_lpm' => '0.5 L/min',
                'tiempo_estabilizacion_seg' => 60,
                'pasos_modo_mantenimiento' => [
                    ['paso' => 'Con el detector apagado, mantener presionado el botón principal continuamente pasando por la cuenta regresiva de encendido hasta que aparezca «CAL» / «AUTO-ZERO».'],
                    ['paso' => 'Alternativamente, con el equipo encendido, mantener presionado el botón durante toda la cuenta de apagado (3-2-1) y continuar sosteniendo para acceder a la secuencia de mantenimiento/calibración.'],
                    ['paso' => 'Para configuración avanzada (umbrales TWA/STEL, intervalo de calibración y bloqueo de sensores), conectar al adaptador IR USB con el software Honeywell Safety Suite / Fleet Manager II.'],
                ],
                'pasos_calibracion' => [
                    ['paso' => 'En pantalla «AUTO-ZERO», asegurar aire limpio; el equipo ajustará automáticamente LEL, H₂S y CO a 0 y O₂ a 20.9 %VOL.'],
                    ['paso' => 'Cuando la pantalla muestre «APPLY GAS» y parpadeen los íconos de sensores, acoplar la tapa de calibración BW y aplicar gas patrón a 0.5 L/min.'],
                    ['paso' => 'Esperar ~60 s hasta que el equipo emita doble pitido y muestre «CAL DUE» actualizado (indicando calibración exitosa).'],
                ],
                'advertencias' => 'Asegurar carga de batería superior al 30% antes de iniciar la calibración. El sensor O₂ de 5 años requiere 3 minutos de estabilización si el equipo estuvo completamente descargado.',
                'manual_url' => 'https://automation.honeywell.com/us/en/products/sensing-solutions/gas-and-flame-detection/portables/bw-microclip-series',
                'activo' => true,
            ],
            [
                'marca' => 'Dräger',
                'modelo' => 'X-am 2500 / 5000',
                'titulo' => 'Guía de Modo Mantenimiento y Calibración — Dräger X-am 2500 / 5000',
                'codigo_acceso' => 'PIN Mantenimiento: 001 | PIN Calibración: 002',
                'flujo_recomendado_lpm' => '0.5 L/min',
                'tiempo_estabilizacion_seg' => 60,
                'pasos_modo_mantenimiento' => [
                    ['paso' => 'Con el equipo encendido en modo medición, presionar el botón [+] tres veces seguidas (o mantener [OK] + [+] por 3 s) hasta visualizar el ícono de llave inglesa (Menú Técnico).'],
                    ['paso' => 'Confirmar con [OK] e ingresar la clave «001» (Menú Mantenimiento) o «002» (Menú Calibración directa).'],
                    ['paso' => 'Seleccionar calibración de aire fresco (Fresh Air Cal), calibración de canal individual (Single Gas) o multigas (Multi-Gas Cal).'],
                ],
                'pasos_calibracion' => [
                    ['paso' => 'Ejecutar primero «Calibración de Aire Fresco» y confirmar con [OK].'],
                    ['paso' => 'Conectar la cuna de calibración Dräger con cilindro MRC a 0.5 L/min y seleccionar «Multi-Gas Cal».'],
                    ['paso' => 'Esperar a que desaparezca el ícono de reloj de arena y se muestre «OK» en cada canal calibrado.'],
                ],
                'advertencias' => 'Si el equipo cuenta con bomba externa Dräger X-am Pump, realizar prueba de estanqueidad (tapar entrada 5 s) antes de iniciar mediciones.',
                'manual_url' => 'https://www.draeger.com',
                'activo' => true,
            ],
        ];

        foreach ($guias as $data) {
            $guia = GuiaEquipo::updateOrCreate(
                ['marca' => $data['marca'], 'modelo' => $data['modelo']],
                $data
            );

            // Vincular automáticamente con equipos existentes de la misma marca y modelo
            Equipo::whereRaw('LOWER(marca) = ?', [mb_strtolower($data['marca'])])
                ->whereRaw('LOWER(modelo) = ?', [mb_strtolower($data['modelo'])])
                ->whereNull('guia_equipo_id')
                ->update(['guia_equipo_id' => $guia->id]);
        }

        // Agregar nota específica de ejemplo en el GMI GS700 serie 724295 (Folio 26-0477)
        Equipo::where('numero_serie', '724295')
            ->whereNull('instrucciones_mantenimiento')
            ->update([
                'instrucciones_mantenimiento' => 'Unidad GS700 configurada con 6 canales activos (incluye rango alto 99.9 %VOL CH4 y trazas 792 ppm CH4). Validar drenado de trampa de agua antes de conectar regulador a demanda.',
            ]);
    }
}

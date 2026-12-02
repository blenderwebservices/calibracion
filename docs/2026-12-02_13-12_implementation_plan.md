# Plan de Implementación — LIMS Enjoy Safety (Laravel + FilamentPHP + Frontend)

## Objetivo
Construir la plataforma web **LIMS Enjoy Safety** (Laboratorio de Calibración de Detectores de Gas, ISO/IEC 17025) con **Laravel 12 + FilamentPHP** como panel administrativo/operativo y un **Frontend interactivo** fiel a los prototipos incluidos (`docs/prototipo-1.html` y `docs/prototipo-3.html`), conectado de extremo a extremo a la base de datos relacional y al motor matemático GUM (JCGM 100:2008).

## Arquitectura y Módulos

### 1. Base de Datos Relacional y Modelos Eloquent
Migraciones compatibles con SQLite (entorno local Herd) y PostgreSQL siguiendo `docs/requerimientos-2.md`:
- `users`: Extendido con `puesto`, `rol` (`RECEPCION`, `VENTAS`, `TECNICO`, `SUPERVISOR`, `GERENTE_TECNICO`, `ADMIN`), `firma_digital_url`, `activo`.
- `clientes` y `contactos_cliente`: Directorio relacional (BD1/BD2) con validación de RFC, dirección desglosada y relación 1:N.
- `equipos` y `equipo_sensores_config`: Padrón de detectores por marca/modelo/serie y configuración de hasta 6 canales (unidad equipo, unidad SI, resolución, decimales, conversión `%LEL -> cmol·mol⁻¹`, factor *t*-Student).
- `cilindros_mrc` y `mrc_componentes`: Catálogo de gases patrón (LINDE / CENAM) con fecha de caducidad y bloqueo automático de vencidos.
- `ordenes_servicio` (`FA71.1_0`): Solicitud, condiciones comerciales, matriz booleana de revisión de capacidad y asignación de folio `AA-NNNN`.
- `checklists_recepcion` y `evidencias_fotograficas` (`FM74.1_0`): Logística, accesorios, integridad física, SLA (+7 días), resguardo (+2 años) y fotos.
- `cotizaciones` (`FA71.2_0`): Cotización nativa con partidas, subtotal, IVA 16%, total y estatus de aprobación.
- `sesiones_calibracion` y `mediciones_canal` (`FM74.2_0` + `FM72.1_1`): Condiciones ambientales inicial/final, diagnóstico *As-Found*, 3 lecturas de calibración (`L1`, `L2`, `L3`) y resultados GUM persistidos.
- `certificados_emitidos` (`FM78.1_0`): Folio, fecha emisión, próxima sugerida (+365 días), hash SHA-256 y token QR único.
- `audit_logs`: Bitácora inmutable ISO/IEC 17025.

### 2. Motor Matemático Metrológico (`App\Services\GumCalculatorService`)
- Implementa JCGM 100:2008 / GUM en doble precisión (`float64`).
- Corrige los 4 errores detectados en el Excel heredado (`5_DatosC`):
  1. Promedio estricto `Lp` solo sobre `[L1_SI, L2_SI, L3_SI]`.
  2. Contribuciones porcentuales normalizadas contra su propio `u_c^2` garantizando suma exacta `100.00%`.
  3. Conversión exacta `%LEL -> cmol·mol⁻¹` y resolución convertida `Res_SI = Res * factor`.
  4. Parametrización del factor de Student (`f_t = 1.32` o `1.0`).

### 3. Panel Administrativo FilamentPHP (`/admin`)
- Tema personalizado **Enjoy Safety** (esmeralda/pizarra).
- Widgets en Dashboard: KPIs operativos, alertas de caducidad de cilindros MRC, alertas de resguardo a 2 años y órdenes recientes.
- Recursos CRUD completos con Relation Managers y acciones de negocio:
  - Órdenes de Servicio (`OrdenServicioResource`) con acción de aprobación técnica, acceso directo a la mesa de trabajo frontend y emisión de certificado.
  - Clientes (`ClienteResource` + Contactos + Equipos).
  - Equipos Detectores (`EquipoResource` + Sensores).
  - Cilindros MRC (`CilindroMrcResource` + Componentes + badges de vigencia).
  - Cotizaciones (`CotizacionResource`).
  - Certificados Emitidos (`CertificadoEmitidoResource`).
  - Bitácora de Auditoría (`AuditLogResource`, solo lectura) y Usuarios (`UserResource`).

### 4. Frontend Interactivo (Basado en Prototipos 1 y 3)
- **Mesa de Trabajo LIMS (`/` y `/ordenes/{folio}`)** — Fiel a `docs/prototipo-1.html`:
  - Barra institucional `ENJOY SAFETY | LIMS Metrología (ISO/IEC 17025 • EMA)` con selector de orden activa.
  - 7 pestañas interactivas conectadas a la base de datos: `FA71.1_0`, `FM74.1_0` (con subida de fotos), `FM74.2_0` (bloqueo de MRC caducado), `FA71.2_0` (cotización editable), `FM72.1_1` (cálculo GUM en tiempo real + firma/bloqueo), `FM78.1_0` (certificado oficial imprimible con QR real y PDF print CSS) y `BD1/BD2` (resumen catálogos y acceso al ETL).
- **Asistente ETL de Migración BD1 y BD2 (`/etl`)** — Fiel a `docs/prototipo-3.html`:
  - Consola oscura de ingeniería de datos en 3 pasos: Auditoría de anomalías (con carga `.xlsx`/`.csv` vía SheetJS), 6 reglas interactivas de limpieza/vinculación FK + asignación manual, y generación de script SQL transaccional + **importación real a la base de datos** vía API Laravel.
- **Verificación Pública QR (`/verify/{folio}`):**
  - Página pública de validación de autenticidad del certificado con hash SHA-256 y resultados metrológicos.

### 5. Datos Precargados y Pruebas
- Seeder con el caso real completo: **Folio `26-0477`** (`TCEM TECHNICAL SERVICES COMPANY` / `GMI GS700` / Serie `724295`), los 6 canales de medición, cilindros LINDE (`L-605162`, `L407183`, `L-D410064`, y `L-490112-EXP` vencido), muestras auditadas de `BD1`/`BD2` y órdenes adicionales en distintos estatus.
- Pruebas automatizadas (`phpunit` / `artisan test`) para el motor GUM, bloqueo de MRC vencidos, endpoints de persistencia, importación ETL y verificación QR.
- Verificación visual en navegador sobre `http://calibracion.test`.

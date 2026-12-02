<?php

namespace App\Services;

use App\Models\ChecklistRecepcion;
use App\Models\CilindroMrc;
use App\Models\Cliente;
use App\Models\ContactoCliente;
use App\Models\Equipo;
use App\Models\EquipoSensorConfig;
use App\Models\MedicionCanal;
use App\Models\MrcComponente;
use App\Models\OrdenServicio;
use App\Models\SesionCalibracion;
use App\Models\User;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use OpenSpout\Common\Entity\Cell\FormulaCell;
use OpenSpout\Reader\XLSX\Reader;

class ExcelLimsImporterService
{
    private const ESTADO_MAP = [
        'cdmx' => 'Ciudad de México',
        'cmx' => 'Ciudad de México',
        'df' => 'Ciudad de México',
        'd.f.' => 'Ciudad de México',
        'ciudad de mexico' => 'Ciudad de México',
        'ciudad de méxico' => 'Ciudad de México',
        'mex.' => 'Estado de México',
        'mex' => 'Estado de México',
        'mexico' => 'Estado de México',
        'méxico' => 'Estado de México',
        'edo. mex.' => 'Estado de México',
        'edo mex' => 'Estado de México',
        'estado de mexico' => 'Estado de México',
        'estado de méxico' => 'Estado de México',
        'gto.' => 'Guanajuato',
        'gto' => 'Guanajuato',
        'n.l.' => 'Nuevo León',
        'nl' => 'Nuevo León',
        'nuevo leon' => 'Nuevo León',
        'tab.' => 'Tabasco',
        'tab' => 'Tabasco',
        'qro.' => 'Querétaro',
        'qro' => 'Querétaro',
        'queretaro' => 'Querétaro',
        'ver.' => 'Veracruz',
        'jal.' => 'Jalisco',
        'pue.' => 'Puebla',
        'hgo.' => 'Hidalgo',
        'coah.' => 'Coahuila',
        'chih.' => 'Chihuahua',
        'son.' => 'Sonora',
        'tamps.' => 'Tamaulipas',
        'slp' => 'San Luis Potosí',
        's.l.p.' => 'San Luis Potosí',
        'ags.' => 'Aguascalientes',
        'b.c.' => 'Baja California',
        'camp.' => 'Campeche',
        'chis.' => 'Chiapas',
        'dgo.' => 'Durango',
        'mich.' => 'Michoacán',
        'mor.' => 'Morelos',
        'oax.' => 'Oaxaca',
        'q.roo' => 'Quintana Roo',
        'sin.' => 'Sinaloa',
        'tlax.' => 'Tlaxcala',
        'yuc.' => 'Yucatán',
        'zac.' => 'Zacatecas',
    ];

    private const DOMAIN_OVERRIDES = [
        'tcenergy.com' => 'TCEM TECHNICAL SERVICES',
        'bachoco.net' => 'BACHOCO',
        'bardahl.com.mx' => 'BARDAHL',
        'engie.com' => 'ENGIE',
        'infra.com.mx' => 'INFRA',
        'inova-mexico.com' => 'INOVA',
        'bayer.com' => 'BAYER',
    ];

    /**
     * Extrae todas las filas crudas de BD1 y BD2 desde un archivo .xlsx real (usando valores calculados de fórmulas).
     *
     * @return array{clientes: array<int, array<string, mixed>>, contactos: array<int, array<string, mixed>>}
     */
    public function extractRawCatalogs(string $filepath): array
    {
        $clientes = [];
        $contactos = [];

        $reader = new Reader;
        $reader->open($filepath);

        foreach ($reader->getSheetIterator() as $sheet) {
            $sheetName = trim($sheet->getName());

            if ($sheetName === 'BD1') {
                $rowNum = 0;
                foreach ($sheet->getRowIterator() as $row) {
                    $rowNum++;
                    if ($rowNum === 1) {
                        continue;
                    }
                    $vals = $this->rowValues($row);
                    $razon = trim((string) ($vals[1] ?? ''));
                    if ($razon === '') {
                        continue;
                    }
                    $clientes[] = [
                        'rowExcel' => $rowNum,
                        'numeroCliente' => isset($vals[0]) ? trim((string) $vals[0]) : '',
                        'razonSocial' => (string) ($vals[1] ?? ''),
                        'rfc' => isset($vals[2]) ? trim((string) $vals[2]) : '',
                        'calleNumero' => isset($vals[3]) ? trim((string) $vals[3]) : '',
                        'colonia' => isset($vals[4]) ? trim((string) $vals[4]) : '',
                        'municipio' => isset($vals[5]) ? trim((string) $vals[5]) : '',
                        'estado' => isset($vals[6]) ? trim((string) $vals[6]) : '',
                        'cp' => isset($vals[7]) ? trim((string) $vals[7]) : '',
                    ];
                }
            }

            if ($sheetName === 'BD2') {
                $rowNum = 0;
                foreach ($sheet->getRowIterator() as $row) {
                    $rowNum++;
                    if ($rowNum === 1) {
                        continue;
                    }
                    $vals = $this->rowValues($row);
                    $nombre = trim((string) ($vals[0] ?? ''));
                    if ($nombre === '') {
                        continue;
                    }
                    $contactos[] = [
                        'rowExcel' => $rowNum,
                        'nombre' => (string) ($vals[0] ?? ''),
                        'empresaTexto' => '',
                        'telefono' => isset($vals[1]) ? trim((string) $vals[1]) : '',
                        'celular' => isset($vals[2]) ? trim((string) $vals[2]) : '',
                        'email' => isset($vals[3]) ? trim((string) $vals[3]) : '',
                    ];
                }
            }
        }

        $reader->close();

        return [
            'clientes' => $clientes,
            'contactos' => $contactos,
        ];
    }

    /**
     * Limpia, deduplica, enlaza por dominio/razón social e importa BD1 y BD2 a la base de datos en una transacción ACID.
     *
     * @return array<string, int>
     */
    public function importCatalogsFromExcel(string $filepath): array
    {
        $raw = $this->extractRawCatalogs($filepath);

        $clientesImportados = 0;
        $contactosImportados = 0;
        $contactosHuerfanos = 0;
        $duplicadosOmitidos = 0;

        DB::transaction(function () use ($filepath, $raw, &$clientesImportados, &$contactosImportados, &$contactosHuerfanos, &$duplicadosOmitidos) {
            $tempSeq = 9001;
            $clientesIndex = [];

            foreach ($raw['clientes'] as $c) {
                $numRaw = $this->cleanPlaceholder($c['numeroCliente'] ?? '');
                if ($numRaw !== '' && is_numeric($numRaw)) {
                    $numRaw = (string) (int) (float) $numRaw;
                }

                $razon = $this->cleanPlaceholder($c['razonSocial'] ?? '');
                if ($razon === '') {
                    continue;
                }

                $existingByRazon = Cliente::whereRaw('LOWER(razon_social) = ?', [mb_strtolower($razon)])->first();
                $numFinal = $numRaw !== '' ? $numRaw : ($existingByRazon?->numero_cliente ?? sprintf('TMP-%04d', $tempSeq++));

                // Evitar colisión de numero_cliente duplicado en el Excel (ej. dos empresas compartiendo número)
                $existingByNum = Cliente::where('numero_cliente', $numFinal)->first();
                if ($existingByNum && mb_strtolower($existingByNum->razon_social) !== mb_strtolower($razon)) {
                    $numFinal = sprintf('TMP-%04d', $tempSeq++);
                }

                $rfc = $this->cleanPlaceholder($c['rfc'] ?? '');
                $calle = $this->cleanPlaceholder($c['calleNumero'] ?? '');
                $colonia = $this->cleanPlaceholder($c['colonia'] ?? '');
                $municipio = $this->cleanPlaceholder($c['municipio'] ?? '');
                $estado = $this->normalizeEstado($c['estado'] ?? '');
                $cp = $this->formatCp($c['cp'] ?? '');

                $cliente = Cliente::updateOrCreate(
                    ['numero_cliente' => $numFinal],
                    [
                        'razon_social' => $razon,
                        'rfc' => $rfc !== '' ? mb_strtoupper(substr($rfc, 0, 20)) : null,
                        'calle_numero' => $calle !== '' ? $calle : null,
                        'colonia' => $colonia !== '' ? $colonia : null,
                        'municipio_delegacion' => $municipio !== '' ? $municipio : null,
                        'estado' => $estado !== '' ? $estado : null,
                        'codigo_postal' => $cp !== '' ? $cp : null,
                        'activo' => true,
                    ]
                );

                $clientesIndex[] = $cliente;
                $clientesImportados++;
            }

            // Incluir clientes ya existentes en BD para el cruce de contactos
            $allClientes = Cliente::all();
            $seenContacts = [];

            foreach ($raw['contactos'] as $cnt) {
                $nombre = $this->cleanPlaceholder($cnt['nombre'] ?? '');
                $email = mb_strtolower($this->cleanPlaceholder($cnt['email'] ?? ''));
                $telefono = $this->cleanPlaceholder($cnt['telefono'] ?? '');
                $celular = $this->cleanPlaceholder($cnt['celular'] ?? '');

                if ($nombre === '') {
                    continue;
                }

                $sig = mb_strtolower($nombre).'|'.$email;
                if (isset($seenContacts[$sig])) {
                    $duplicadosOmitidos++;
                    continue;
                }
                $seenContacts[$sig] = true;

                $matched = $this->matchClienteForContact($email, $allClientes);
                if (! $matched) {
                    $contactosHuerfanos++;
                    continue;
                }

                ContactoCliente::updateOrCreate(
                    [
                        'cliente_id' => $matched->id,
                        'nombre' => $nombre,
                    ],
                    [
                        'email' => $email !== '' ? $email : null,
                        'telefono' => $telefono !== '' ? substr($telefono, 0, 60) : null,
                        'celular' => $celular !== '' ? substr($celular, 0, 60) : null,
                    ]
                );
                $contactosImportados++;
            }

            app(AuditLoggerService::class)->log(
                tabla: 'clientes',
                registroId: 0,
                accion: 'ETL_IMPORT',
                usuarioId: Auth::id(),
                datosNuevos: [
                    'origen' => basename($filepath),
                    'clientes_importados' => $clientesImportados,
                    'contactos_importados' => $contactosImportados,
                    'contactos_huerfanos' => $contactosHuerfanos,
                    'duplicados_omitidos' => $duplicadosOmitidos,
                ]
            );
        });

        return [
            'clientes_importados' => $clientesImportados,
            'contactos_importados' => $contactosImportados,
            'contactos_huerfanos' => $contactosHuerfanos,
            'duplicados_omitidos' => $duplicadosOmitidos,
        ];
    }

    /**
     * Importa un libro completo de calibración Enjoy Safety (1_App, 2_Chk, 3_Diag, 5_DatosC)
     * creando o actualizando la OrdenServicio, Equipo, Sensores, Checklist, Sesión y Mediciones GUM.
     */
    public function importCalibrationWorkbook(string $filepath): OrdenServicio
    {
        $sheets = [];
        $reader = new Reader;
        $reader->open($filepath);

        foreach ($reader->getSheetIterator() as $sheet) {
            $name = trim($sheet->getName());
            if (! in_array($name, ['1_App', '2_Chk', '3_Diag', '5_DatosC'], true)) {
                continue;
            }
            $rows = [];
            $r = 0;
            foreach ($sheet->getRowIterator() as $row) {
                $r++;
                $rows[$r] = $this->rowValues($row);
            }
            $sheets[$name] = $rows;
        }
        $reader->close();

        $app = $sheets['1_App'] ?? [];
        $chk = $sheets['2_Chk'] ?? [];
        $diag = $sheets['3_Diag'] ?? [];
        $datosC = $sheets['5_DatosC'] ?? [];

        $razonSocial = $this->findAdjacentValue($app, 'Razón social:') ?: 'CLIENTE IMPORTADO';
        $rfc = $this->findAdjacentValue($app, 'RFC:');
        $calle = $this->findAdjacentValue($app, 'Calle y número:');
        $colonia = $this->findAdjacentValue($app, 'Colonia:');
        $municipio = $this->findAdjacentValue($app, 'Municipio o delegación:');
        $estado = $this->normalizeEstado($this->findAdjacentValue($app, 'Estado:') ?: '');
        $cp = $this->formatCp($this->findAdjacentValue($app, 'CP:') ?: '');
        $contactoNombre = $this->findAdjacentValue($app, 'Nombre:') ?: 'Contacto Principal';
        $contactoEmail = $this->findAdjacentValue($app, 'Correo electrónico:');
        $contactoTel = $this->findAdjacentValue($app, 'Teléfono/celular:');

        $descripcion = $this->findAdjacentValue($app, 'Descripción:') ?: 'Detector multigas';
        $marca = $this->findAdjacentValue($app, 'Marca:') ?: 'GENERICO';
        $modelo = $this->findAdjacentValue($app, 'Modelo:') ?: 'MODELO';
        $serie = (string) ($this->findAdjacentValue($app, 'No. Serie:') ?: 'S/N-'.time());
        $idClienteEq = $this->findAdjacentValue($app, 'Identificación Cliente');

        $folio = (string) ($this->findFolioInApp($app) ?: OrdenServicio::generarSiguienteFolio());

        return DB::transaction(function () use (
            $razonSocial, $rfc, $calle, $colonia, $municipio, $estado, $cp,
            $contactoNombre, $contactoEmail, $contactoTel,
            $descripcion, $marca, $modelo, $serie, $idClienteEq,
            $folio, $chk, $diag, $datosC
        ) {
            $cliente = Cliente::whereRaw('LOWER(razon_social) LIKE ?', ['%'.mb_strtolower(substr($razonSocial, 0, 24)).'%'])->first();
            if (! $cliente) {
                $cliente = Cliente::create([
                    'razon_social' => $razonSocial,
                    'rfc' => $rfc ?: null,
                    'calle_numero' => $calle ?: null,
                    'colonia' => $colonia ?: null,
                    'municipio_delegacion' => $municipio ?: null,
                    'estado' => $estado ?: null,
                    'codigo_postal' => $cp ?: null,
                    'activo' => true,
                ]);
            }

            $contacto = ContactoCliente::updateOrCreate(
                ['cliente_id' => $cliente->id, 'nombre' => $contactoNombre],
                [
                    'email' => $contactoEmail ?: null,
                    'telefono' => $contactoTel ?: null,
                    'es_principal' => true,
                ]
            );

            $equipo = Equipo::updateOrCreate(
                ['marca' => $marca, 'modelo' => $modelo, 'numero_serie' => $serie],
                [
                    'cliente_id' => $cliente->id,
                    'descripcion' => $descripcion,
                    'id_interno_cliente' => $idClienteEq ?: null,
                    'tipo_equipo' => 'PORTATIL',
                ]
            );

            $fechaCal = $this->parseDate($datosC[2][3] ?? null) ?? now()->toDateString();
            $fechaRec = $this->findDateInSheet($chk, 'Fecha de recepción:') ?? $fechaCal;
            $fechaTerm = $this->findDateInSheet($chk, 'Fecha estimada') ?? Carbon::parse($fechaRec)->addDays(7)->toDateString();

            $gerente = User::where('rol', 'GERENTE_TECNICO')->first();
            $tecnico = User::where('rol', 'TECNICO')->first();
            $supervisor = User::where('rol', 'SUPERVISOR')->first();

            $orden = OrdenServicio::updateOrCreate(
                ['folio_certificado' => $folio],
                [
                    'cliente_id' => $cliente->id,
                    'contacto_id' => $contacto->id,
                    'equipo_id' => $equipo->id,
                    'estatus' => 'APROBADO_CALIBRACION',
                    'fecha_solicitud' => $fechaRec,
                    'condicion_pago' => 'CREDITO',
                    'magnitud_medir' => 'Fracción de cantidad de sustancia',
                    'metodo_solicitado' => 'Método de comparación directa con MRC (CEM QU-012)',
                    'cap_metodo' => true,
                    'cap_equipo' => true,
                    'cap_personal' => true,
                    'cap_tiempo' => true,
                    'metodo_apropiado' => true,
                    'es_capaz' => true,
                    'servicio_aprobado' => true,
                    'aprobado_por_id' => $gerente?->id,
                    'fecha_aprobacion_solicitud' => now(),
                ]
            );

            ChecklistRecepcion::updateOrCreate(
                ['orden_id' => $orden->id],
                [
                    'metodo_recepcion' => 'ENTREGA_PERSONAL',
                    'paqueteria_nombre' => 'Entrega Personal',
                    'fecha_recepcion' => $fechaRec,
                    'fecha_estimada_termino' => $fechaTerm,
                    'fecha_limite_resguardo' => Carbon::parse($fechaRec)->addYears(2)->toDateString(),
                    'recibido_por_nombre' => $this->findAdjacentValue($chk, 'Recibió:') ?: 'Recepción',
                    'calibracion_vencida' => true,
                    'tornillos_completos' => true,
                    'buen_estado_carcasa' => true,
                    'equipo_enciende' => true,
                    'buen_estado_pantalla' => true,
                ]
            );

            $sesion = SesionCalibracion::updateOrCreate(
                ['orden_id' => $orden->id],
                [
                    'fecha_diagnostico' => $fechaRec,
                    'fecha_calibracion' => $fechaCal,
                    'temp_inicial_c' => (float) ($datosC[3][1] ?? 17.9),
                    'humedad_inicial_pct' => (float) ($datosC[4][1] ?? 60.0),
                    'presion_inicial_hpa' => (float) ($datosC[5][1] ?? 785.0),
                    'temp_final_c' => (float) ($datosC[15][1] ?? 17.9),
                    'humedad_final_pct' => (float) ($datosC[16][1] ?? 59.4),
                    'presion_final_hpa' => (float) ($datosC[17][1] ?? 785.0),
                    'tecnico_id' => $tecnico?->id,
                    'supervisor_id' => $supervisor?->id,
                    'gerente_autoriza_id' => $gerente?->id,
                ]
            );

            // Parsear canales desde 5_DatosC (filas 8..13) cruzados con 3_Diag
            $gum = app(GumCalculatorService::class);
            $diagMap = $this->extractDiagRows($diag);

            $canalNum = 0;
            for ($r = 8; $r <= 13; $r++) {
                $row = $datosC[$r] ?? null;
                if (! $row || empty($row[0])) {
                    continue;
                }
                $canalNum++;
                $sensorNombre = trim((string) $row[0]);
                $unidadSi = trim((string) ($row[1] ?? 'cmol·mol⁻¹'));
                $valorCert = (float) ($row[2] ?? 0);
                $uMrcVal = (float) ($row[3] ?? 0.05);
                $kVal = (float) ($row[4] ?? 2.0);
                $resolucion = (float) ($row[5] ?? 1.0);
                $decimales = is_numeric($row[6] ?? null) ? (int) $row[6] : 0;

                $isLel = is_numeric($row[7] ?? null) && is_numeric($row[8] ?? null);
                $l1 = $isLel ? (float) $row[7] : (float) ($row[10] ?? 0);
                $l2 = $isLel ? (float) $row[8] : (float) ($row[11] ?? 0);
                $l3 = $isLel ? (float) $row[9] : (float) ($row[12] ?? 0);

                $diagInfo = $diagMap[$canalNum - 1] ?? null;
                $lote = $diagInfo['lote'] ?? 'L-605162';
                $marcaMrc = $diagInfo['marca'] ?? 'LINDE';
                $caducidad = $diagInfo['caducidad'] ?? now()->addYear()->toDateString();
                $diagCruda = (float) ($diagInfo['lectura_cruda'] ?? $l1);

                $cilindro = CilindroMrc::firstOrCreate(
                    ['marca' => $marcaMrc, 'numero_lote' => $lote],
                    ['fecha_caducidad' => $caducidad, 'trazabilidad' => 'CENAM', 'activo' => true]
                );

                $mrcComp = MrcComponente::firstOrCreate(
                    [
                        'cilindro_mrc_id' => $cilindro->id,
                        'valor_certificado' => $valorCert,
                        'unidad_si' => $unidadSi,
                    ],
                    [
                        'gas_analito' => $sensorNombre,
                        'incertidumbre_expandida' => $uMrcVal,
                        'factor_k' => $kVal,
                    ]
                );

                $sensorConfig = EquipoSensorConfig::updateOrCreate(
                    ['equipo_id' => $equipo->id, 'orden_canal' => $canalNum],
                    [
                        'nombre_sensor' => $sensorNombre,
                        'analito' => $sensorNombre,
                        'unidad_lectura_equipo' => $isLel ? '%LEL' : (str_contains($unidadSi, 'µmol') ? 'ppm' : '%VOL'),
                        'unidad_si' => $unidadSi,
                        'resolucion' => $resolucion,
                        'decimales_reporte' => $decimales,
                        'tiene_conversion_lel' => $isLel,
                        'factor_conversion' => $isLel ? (2.516 / 50.36) : 1.0,
                        'usar_factor_student' => $isLel,
                    ]
                );

                $medicion = MedicionCanal::firstOrNew([
                    'sesion_id' => $sesion->id,
                    'sensor_config_id' => $sensorConfig->id,
                ]);
                $medicion->mrc_componente_id = $mrcComp->id;
                $medicion->lectura_diagnostico_cruda = $diagCruda;
                $medicion->l1_cruda = $l1;
                $medicion->l2_cruda = $l2;
                $medicion->l3_cruda = $l3;
                $gum->hydrateMedicion($medicion, $sensorConfig, $mrcComp);
                $medicion->save();
            }

            app(AuditLoggerService::class)->log(
                tabla: 'ordenes_servicio',
                registroId: $orden->id,
                accion: 'EXCEL_IMPORT',
                usuarioId: Auth::id(),
                datosNuevos: ['folio' => $orden->folio_certificado, 'canales' => $canalNum]
            );

            return $orden;
        });
    }

    private function rowValues($row): array
    {
        $out = [];
        foreach ($row->getCells() as $idx => $cell) {
            $v = $cell instanceof FormulaCell ? $cell->getComputedValue() : $cell->getValue();
            if ($v instanceof DateTimeInterface) {
                $out[$idx] = $v->format('Y-m-d');
            } else {
                $out[$idx] = $v;
            }
        }

        return $out;
    }

    private function cleanPlaceholder(mixed $val): string
    {
        $str = trim((string) preg_replace('/[\r\n]+/', ' ', (string) ($val ?? '')));
        if ($str === '' || preg_match('/^[-–—]+$/', $str) || in_array(mb_strtolower($str), ['n/a', 'nan', 'null'], true)) {
            return '';
        }

        return $str;
    }

    private function formatCp(mixed $val): string
    {
        $clean = $this->cleanPlaceholder($val);
        if ($clean === '') {
            return '';
        }
        $clean = preg_replace('/\.0+$/', '', $clean);
        $digits = preg_replace('/\D/', '', $clean);
        if ($digits === '') {
            return '';
        }

        return substr(str_pad($digits, 5, '0', STR_PAD_LEFT), 0, 5);
    }

    private function normalizeEstado(mixed $val): string
    {
        $clean = $this->cleanPlaceholder($val);
        if ($clean === '') {
            return '';
        }
        $key = mb_strtolower($clean);

        return self::ESTADO_MAP[$key] ?? $clean;
    }

    private function matchClienteForContact(string $email, $allClientes): ?Cliente
    {
        if ($email === '' || ! str_contains($email, '@')) {
            return null;
        }

        $domain = mb_strtolower(explode('@', $email)[1] ?? '');
        $genericDomains = ['gmail.com', 'hotmail.com', 'outlook.com', 'yahoo.com', 'yahoo.com.mx', 'live.com', 'live.com.mx', 'icloud.com', 'prodigy.net.mx'];
        if (in_array($domain, $genericDomains, true)) {
            return null;
        }

        if (isset(self::DOMAIN_OVERRIDES[$domain])) {
            $needle = mb_strtolower(self::DOMAIN_OVERRIDES[$domain]);
            $found = $allClientes->first(fn (Cliente $c) => str_contains(mb_strtolower($c->razon_social), $needle));
            if ($found) {
                return $found;
            }
        }

        // Token principal del dominio (ej. "safeclimb.mx" -> "safeclimb")
        $token = explode('.', $domain)[0] ?? '';
        $tokenClean = preg_replace('/[^a-z0-9]/', '', $token);
        if (strlen($tokenClean) < 4) {
            return null;
        }

        return $allClientes->first(function (Cliente $c) use ($tokenClean) {
            $razonClean = preg_replace('/[^a-z0-9]/', '', mb_strtolower($c->razon_social));

            return str_contains($razonClean, $tokenClean);
        });
    }

    private function findAdjacentValue(array $rows, string $labelNeedle): ?string
    {
        foreach ($rows as $row) {
            foreach ($row as $idx => $val) {
                if (is_string($val) && str_contains(mb_strtolower(trim($val)), mb_strtolower($labelNeedle))) {
                    for ($next = $idx + 1; $next <= $idx + 3; $next++) {
                        if (isset($row[$next]) && trim((string) $row[$next]) !== '') {
                            return trim((string) $row[$next]);
                        }
                    }
                }
            }
        }

        return null;
    }

    private function findFolioInApp(array $rows): ?string
    {
        foreach ($rows as $row) {
            foreach ($row as $idx => $val) {
                if (is_string($val) && str_contains(mb_strtolower($val), 'certifficado') || (is_string($val) && str_contains(mb_strtolower($val), 'certificado'))) {
                    for ($next = $idx + 1; $next <= $idx + 3; $next++) {
                        if (isset($row[$next]) && preg_match('/^\d{2}-\d{3,5}$/', trim((string) $row[$next]))) {
                            return trim((string) $row[$next]);
                        }
                    }
                }
            }
        }

        return null;
    }

    private function findDateInSheet(array $rows, string $labelNeedle): ?string
    {
        foreach ($rows as $row) {
            foreach ($row as $idx => $val) {
                if (is_string($val) && str_contains(mb_strtolower($val), mb_strtolower($labelNeedle))) {
                    for ($next = $idx + 1; $next <= $idx + 4; $next++) {
                        $parsed = $this->parseDate($row[$next] ?? null);
                        if ($parsed) {
                            return $parsed;
                        }
                    }
                }
            }
        }

        return null;
    }

    private function parseDate(mixed $val): ?string
    {
        if (! $val) {
            return null;
        }
        $str = trim((string) $val);
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $str)) {
            return substr($str, 0, 10);
        }

        return null;
    }

    private function extractDiagRows(array $diagRows): array
    {
        $result = [];
        foreach ($diagRows as $row) {
            $marca = isset($row[1]) ? trim((string) $row[1]) : '';
            $lote = isset($row[2]) ? trim((string) $row[2]) : '';
            if ($marca !== '' && $lote !== '' && $marca !== 'Marca' && ! str_contains(mb_strtolower($marca), 'material')) {
                $cruda = is_numeric($row[7] ?? null) ? (float) $row[7] : (float) ($row[8] ?? 0);
                $result[] = [
                    'sensor' => trim((string) ($row[0] ?? '')),
                    'marca' => $marca,
                    'lote' => $lote,
                    'caducidad' => $this->parseDate($row[3] ?? null) ?? now()->addYear()->toDateString(),
                    'lectura_cruda' => $cruda,
                ];
            }
        }

        return $result;
    }
}

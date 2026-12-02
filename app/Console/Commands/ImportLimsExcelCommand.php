<?php

namespace App\Console\Commands;

use App\Services\ExcelLimsImporterService;
use Illuminate\Console\Command;

class ImportLimsExcelCommand extends Command
{
    protected $signature = 'lims:import-excel
                            {path=docs/26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx : Ruta al archivo .xlsx}
                            {--only-catalogs : Importar únicamente BD1 (Clientes) y BD2 (Contactos)}';

    protected $description = 'Importa catálogos BD1/BD2 y/o un expediente completo de calibración desde un libro Excel (.xlsx) de Enjoy Safety';

    public function handle(ExcelLimsImporterService $importer): int
    {
        $path = $this->argument('path');
        $fullPath = str_starts_with($path, '/') ? $path : base_path($path);

        if (! file_exists($fullPath)) {
            $this->error("Archivo no encontrado: {$fullPath}");

            return self::FAILURE;
        }

        $this->info("Leyendo archivo Excel: {$fullPath}");

        $stats = $importer->importCatalogsFromExcel($fullPath);
        $this->info(sprintf(
            'Catálogos BD1/BD2 importados -> Clientes: %d | Contactos vinculados: %d | Duplicados omitidos: %d | Huérfanos retenidos: %d',
            $stats['clientes_importados'],
            $stats['contactos_importados'],
            $stats['duplicados_omitidos'],
            $stats['contactos_huerfanos'],
        ));

        if (! $this->option('only-catalogs')) {
            $orden = $importer->importCalibrationWorkbook($fullPath);
            $this->info("Expediente de calibración importado/actualizado: Folio {$orden->folio_certificado} ({$orden->cliente->razon_social})");
        }

        return self::SUCCESS;
    }
}

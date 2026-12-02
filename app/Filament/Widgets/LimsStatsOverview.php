<?php

namespace App\Filament\Widgets;

use App\Models\CertificadoEmitido;
use App\Models\CilindroMrc;
use App\Models\Cliente;
use App\Models\Equipo;
use App\Models\OrdenServicio;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LimsStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $ordenesActivas = OrdenServicio::whereNotIn('estatus', ['ENTREGADO', 'RECHAZADO'])->count();
        $certificados = CertificadoEmitido::count();
        $mrcVigentes = CilindroMrc::whereDate('fecha_caducidad', '>', now()->toDateString())->count();
        $mrcVencidos = CilindroMrc::whereDate('fecha_caducidad', '<=', now()->toDateString())->count();
        $mrcPorVencer = CilindroMrc::whereDate('fecha_caducidad', '>', now()->toDateString())
            ->whereDate('fecha_caducidad', '<=', now()->addDays(30)->toDateString())
            ->count();

        return [
            Stat::make('Órdenes Activas', (string) $ordenesActivas)
                ->description('En flujo FA71.1_0 → FM78.1_0')
                ->descriptionIcon(Heroicon::OutlinedClipboardDocumentList)
                ->color('primary'),
            Stat::make('Certificados Emitidos', (string) $certificados)
                ->description('Trazabilidad CENAM + QR')
                ->descriptionIcon(Heroicon::OutlinedCheckBadge)
                ->color('success'),
            Stat::make('Cilindros MRC Vigentes', "{$mrcVigentes} vigentes")
                ->description("{$mrcPorVencer} por vencer (<30d) • {$mrcVencidos} caducado(s)")
                ->descriptionIcon(Heroicon::OutlinedBeaker)
                ->color($mrcVencidos > 0 || $mrcPorVencer > 0 ? 'warning' : 'success'),
            Stat::make('Padrón BD1 / Equipos', Cliente::count().' clientes')
                ->description(Equipo::count().' detectores registrados')
                ->descriptionIcon(Heroicon::OutlinedBuildingOffice2)
                ->color('info'),
        ];
    }
}

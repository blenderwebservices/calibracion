<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\LimsStatsOverview;
use App\Filament\Widgets\MrcVigenciaWidget;
use App\Filament\Widgets\OrdenesRecientesWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('ENJOY SAFETY | LIMS')
            ->colors([
                'primary' => Color::Emerald,
                'gray' => Color::Slate,
                'info' => Color::Sky,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
                'success' => Color::Emerald,
            ])
            ->navigationGroups([
                NavigationGroup::make('Operación LIMS'),
                NavigationGroup::make('Catálogos Maestros'),
                NavigationGroup::make('Calidad y Auditoría'),
                NavigationGroup::make('Frontend Interactivo'),
            ])
            ->navigationItems([
                NavigationItem::make('Mesa de Trabajo LIMS')
                    ->url('/', shouldOpenInNewTab: false)
                    ->icon(Heroicon::OutlinedBeaker)
                    ->group('Frontend Interactivo')
                    ->sort(1),
                NavigationItem::make('Asistente ETL (BD1 / BD2)')
                    ->url('/etl', shouldOpenInNewTab: false)
                    ->icon(Heroicon::OutlinedCircleStack)
                    ->group('Frontend Interactivo')
                    ->sort(2),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                LimsStatsOverview::class,
                OrdenesRecientesWidget::class,
                MrcVigenciaWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}

<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use WallaceMartinss\FilamentEvolution\FilamentEvolutionPlugin;
use Wallacemartinss\FilamentIconPicker\FilamentIconPickerPlugin;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;



class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                // Recomendación: 'Orange' o 'Amber' para gastronomía (estimula el apetito/energía)
                // O mantener 'Indigo/Blue' si buscas algo más corporativo.
                'primary' => Color::Amber, 
                
                'danger'  => Color::Rose,     // Más moderno que el Red estándar
                'gray'    => Color::Slate,    // Un gris más limpio y profesional que Zinc
                'info'    => Color::Cyan, 
                'success' => Color::Emerald,
                'warning' => Color::Yellow,
            ])
            ->registration() // Si quieres que nuevos empleados se registren
            ->passwordReset()
            ->emailVerification()
            ->profile() // Genera automáticamente la página de "Mi Perfil"
            ->authGuard('web')
            ->unsavedChangesAlerts() // Avisa al usuario si intenta cerrar sin guardar
            ->font('Poppins') // Una fuente geométrica y legible para comandas
            ->favicon(asset('images/favicon.png'))
             ->default()
            // ->topNavigation() // Activa la barra superior en lugar de lateral
            ->brandName('Casa Cuina')
            
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
           

            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                // FilamentInfoWidget::class,
            ])
            ->plugin(FilamentEvolutionPlugin::make())
            ->plugin(FilamentShieldPlugin::make())
            ->plugin(FilamentIconPickerPlugin::make())
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            // Optimización para Restaurantes:
            ->sidebarCollapsibleOnDesktop() // Maximiza el espacio para ver tablas de pedidos
            ->databaseNotifications()       // ¡Vital para recibir avisos de nuevos pedidos!
            ->spa()                        // Navegación ultra rápida sin recargar página
            ->authMiddleware([
                Authenticate::class,
            ]);
            
    }
}

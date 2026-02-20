<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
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
use App\Models\Setting;
use WallaceMartinss\FilamentEvolution\FilamentEvolutionPlugin;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\HtmlString;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Illuminate\Support\Facades\Storage;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {

    // 1. Intentamos obtener la configuración de la base de datos
    // Usamos try-catch o un chequeo simple por si la tabla aún no existe (migraciones)
    $settings = null;
    try {
        $settings = Setting::first();
    } catch (\Exception $e) {
        // Silenciamos si hay error al migrar
    }

    // 2. Definimos la lógica del logo
    $logoPath = $settings?->logo;
    
    // Si hay un logo guardado, generamos la URL, si no, una por defecto
    $brandLogo = $logoPath 
        ? Storage::url($logoPath) 
        : asset('logo/logo-cuina.png');

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            
            // ->login(Login::class)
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
            // ->registration() // Si quieres que nuevos empleados se registren
            ->passwordReset()
            ->emailVerification()
            ->profile() // Genera automáticamente la página de "Mi Perfil"
            ->authGuard('web')
            ->unsavedChangesAlerts() // Avisa al usuario si intenta cerrar sin guardar
            ->font('Poppins') // Una fuente geométrica y legible para comandas
            ->favicon(asset('images/favicon.png'))
             ->default()
            // ->topNavigation() // Activa la barra superior en lugar de lateral
            ->brandName($settings?->name ?? '') // También puedes dinamizar el nombre
            ->brandLogo($brandLogo)
            ->brandLogoHeight('5rem') // Puedes usar rem, px o em
            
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
            ->assets([
                // Forzamos la carga del CSS del selector de iconos
                Css::make('filament-icon-picker-styles', asset('vendor/filament-icon-picker/icon-picker.css')),
            ])
            //   acomodando  los icono de lucide
           ->renderHook(
            'panels::head.done',
            fn () => new HtmlString('
                <style>
                    /* 1. Ataca a cualquier SVG que esté dentro del buscador o el picker */
                    .fi-icon-picker-field-option-icon svg,
                    .fi-icon-picker-field-preview-icon svg,
                    .fi-modal svg, 
                    [class*="filament-icon-picker"] svg {
                        width: 24px !important;
                        height: 24px !important;
                        max-width: 24px !important;
                        max-height: 24px !important;
                        display: block;
                    }

                    /* 2. Forzar cuadrícula en el modal del plugin de Wallace Martins */
                    .fi-modal-content .grid, 
                    .fi-icon-picker-field-options {
                        display: grid !important;
                        grid-template-columns: repeat(auto-fill, minmax(60px, 1fr)) !important;
                        gap: 12px !important;
                        padding: 1rem !important;
                    }

                    /* 3. Evitar que el buscador se rompa */
                    .fi-modal-content input {
                        margin-bottom: 1.5rem !important;
                    }

                    /* 4. Estilo para el botón del icono (evita que el botón sea gigante) */
                    .fi-icon-picker-field-option {
                        aspect-ratio: 1 / 1 !important;
                        display: flex !important;
                        align-items: center !important;
                        justify-content: center !important;
                        border: 1px solid #e5e7eb !important;
                        border-radius: 0.5rem !important;
                        transition: all 0.2s;
                    }

                    .fi-icon-picker-field-option:hover {
                        background-color: #f3f4f6 !important;
                        border-color: #d1d5db !important;
                    }
                </style>
            ')
        )
            // Optimización para Restaurantes:
            ->sidebarCollapsibleOnDesktop() // Maximiza el espacio para ver tablas de pedidos
            ->databaseNotifications()       // ¡Vital para recibir avisos de nuevos pedidos!
            ->spa()                        // Navegación ultra rápida sin recargar página
            ->authMiddleware([
                Authenticate::class,
            ]);
            
    }
}

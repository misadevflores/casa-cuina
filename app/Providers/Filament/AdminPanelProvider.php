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
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Illuminate\Support\Facades\Storage;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Assets\Css;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        // Los estilos personalizados del icon picker han sido eliminados
        // El plugin ahora usa sus estilos por defecto (como en la documentación)
    }
    
    //  Funcion para llamar al CSS
    public function register(): void
    {
        parent::register();
        // Usar la ruta en public
        $iconPickerPath = public_path('css/filament/icon-picker.css');
        
        if (file_exists($iconPickerPath)) {
            FilamentAsset::register([
                Css::make('filament-icon-picker-styles', $iconPickerPath),
            ]);
        }
    }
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
            // Optimización para Restaurantes:
            ->sidebarCollapsibleOnDesktop() // Maximiza el espacio para ver tablas de pedidos
            ->databaseNotifications()       // ¡Vital para recibir avisos de nuevos pedidos!
            ->spa()                        // Navegación ultra rápida sin recargar página
            ->authMiddleware([
                Authenticate::class,
            ]);
            
    }
}

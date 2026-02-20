<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
       /* The above code is defining a PHP function that returns a schema for a form. The function is
       likely taking an input parameter `` and using it to generate a schema for a form. The
       schema could include information about the form fields, validation rules, layout, and other
       properties related to the form. */
        return $schema->components([
                Tabs::make('Configuración')
                    ->tabs([
                        // ============================================
                        // TAB 1: INFORMACIÓN GENERAL
                        // ============================================
                       Tab::make('Información General')
                            ->icon('lucide-building')
                            ->schema([
                                Section::make('Datos del Negocio')
                                    ->description('Información básica de tu establecimiento')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label('Nombre del Negocio')
                                                    ->placeholder('Ej: Restaurante La Mesa')
                                                    ->maxLength(100)
                                                    ->required(),
                                                
                                                TextInput::make('phone')
                                                    ->label('Teléfono Principal')
                                                    ->placeholder('+56 9 1234 5678')
                                                    ->tel()
                                                    ->maxLength(20),
                                                
                                                TextInput::make('email')
                                                    ->label('Email de Contacto')
                                                    ->placeholder('contacto@restaurante.cl')
                                                    ->email()
                                                    ->maxLength(100),
                                                
                                                TextInput::make('address')
                                                    ->label('Dirección')
                                                    ->placeholder('Av. Principal 123, Santiago')
                                                    ->columnSpanFull(),
                                            ]),
                                    ]),
                                
                                Section::make('Horarios de Atención')
                                    ->description('Define los horarios de funcionamiento')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                TimePicker::make('start_time')
                                                    ->label('Hora de Apertura')
                                                    ->required(),
                                                
                                                TimePicker::make('end_time')
                                                    ->label('Hora de Cierre')
                                                    ->required(),
                                                
                                                TextInput::make('days_open')
                                                    ->label('Días de Atención')
                                                    ->placeholder('Lunes a Domingo')
                                                    ->maxLength(100),
                                            ]),
                                    ]),
                            ]),

                        // ============================================
                        // TAB 2: WHATSAPP
                        // ============================================
                        Tab::make('WhatsApp')
                            ->icon('lucide-message-circle')
                            ->schema([
                                Section::make('Configuración de API WhatsApp')
                                    ->description('Configura la conexión con Evolution API')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                // TextInput::make('api_url')
                                                //     ->label('URL de la API')
                                                //     ->placeholder('https://api.evolution.com')
                                                //     ->url()
                                                //     ->maxLength(255)
                                                //     ->helperText('URL de tu instancia de Evolution API'),

                                                // TextInput::make('api_token')
                                                //     ->label('Token de API')
                                                //     ->placeholder('tu_token_aqui')
                                                //     ->maxLength(255)
                                                //     ->password()
                                                //     ->revealable()
                                                //     ->helperText('Token de autenticación de la API'),

                                                // TextInput::make('instance_name')
                                                //     ->label('Nombre de Instancia')
                                                //     ->placeholder('casa_cuina')
                                                //     ->maxLength(100)
                                                //     ->helperText('Nombre único de tu instancia WhatsApp'),

                                                TextInput::make('whatsapp_notify')
                                                    ->label('Número de WhatsApp de notificacion para el administrador')
                                                    ->placeholder('+591 7XXX XXXX')
                                                    ->tel()
                                                    ->maxLength(20)
                                                    ->helperText('Ah este numero se le notificara registro del cliente (solo agrega tu numero) este numero no deve estar vinculado con la API de Whatsapp'),
                                            ]),
                                    ]),

                                Section::make('Código QR')
                                    ->description('Sube el código QR de WhatsApp')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                FileUpload::make('qr_code')
                                                    ->label('Imagen del QR')
                                                    ->image()
                                                    ->directory('settings/whatsapp-qr')
                                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                                    ->maxSize(2048)
                                                    ->helperText('Sube la imagen del QR  para  que tu cliente puedan realizar el pago '),

                                                \Filament\Forms\Components\DatePicker::make('qr_expiration_date')
                                                    ->label('Fecha de Caducidad')
                                                    ->helperText('Fecha en que expira el QR actual'),
                                            ]),
                                    ]),

                                Section::make('Mensajes Personalizables')
                                    ->description('Personaliza los mensajes enviados por WhatsApp')
                                    ->schema([
                                        Textarea::make('message_reserva_cliente')
                                            ->label('Mensaje de Confirmación de Reserva')
                                            ->placeholder('¡Hola {nombre}! Tu reserva para el {fecha} a las {hora} ha sido confirmada.')
                                            ->helperText('Variables: {nombre}, {fecha}, {hora}')
                                            ->rows(3)
                                            ->maxLength(500),

                                        Textarea::make('message_evento_cliente')
                                            ->label('Mensaje de Cotización de Eventos')
                                            ->placeholder('¡Hola {nombre}! Gracias por tu interés en nuestro servicio para {evento}. Te contactaremos pronto.')
                                            ->helperText('Variables: {nombre}, {evento}, {fecha}')
                                            ->rows(3)
                                            ->maxLength(500),

                                        Textarea::make('message_brunch_cliente')
                                            ->label('Mensaje de Invitación al Pago (Brunch)')
                                            ->placeholder('¡Hola {nombre}! Tu tipo de entrada es {tipo} con un total de {total_pagar} Bs.')
                                            ->helperText('Variables: {nombre}, {tipo}, {total_pagar}')
                                            ->rows(3)
                                            ->maxLength(500),
                                    ]),

                                Section::make('Precios de Manillas (Brunch)')
                                    ->description('Configura los precios para las manillas del brunch')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('precio_adulto')
                                                    ->label('Precio Adulto (Bs)')
                                                    ->numeric()
                                                    ->default(125)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->prefix('Bs')
                                                    ->helperText('Precio por manilla de adulto'),

                                                TextInput::make('precio_nino')
                                                    ->label('Precio Niño (Bs)')
                                                    ->numeric()
                                                    ->default(80)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->prefix('Bs')
                                                    ->helperText('Precio por manilla de niño/menor'),
                                            ]),
                                    ]),
                            ]),

                        // ============================================
                        // TAB 3: IMÁGENES Y BRANDING
                        // ============================================
                        Tab::make('Imágenes')
                            ->icon('lucide-image')
                            ->schema([
                                Section::make('Logos y Branding')
                                    ->description('Personaliza la apariencia visual de tu sistema')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                FileUpload::make('logo')
                                                    ->label('Logo del Negocio')
                                                    ->image()
                                                    ->imageEditor()
                                                    ->disk('public')
                                                    ->directory('logo/')
                                                    ->visibility('public') 
                                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                                    ->maxSize(2048)
                                                    ->helperText('Formatos: JPG, PNG, WEBP (Máx. 2MB)'),
                                                
                                                FileUpload::make('favicon')
                                                    ->label('Favicon')
                                                    ->image()
                                                    ->disk('public')
                                                    ->visibility('public')
                                                    ->directory('settings/favicon')
                                                    ->acceptedFileTypes(['image/x-icon', 'image/png'])
                                                    ->maxSize(512)
                                                    ->helperText('Icono para el navegador (Máx. 512KB)'),
                                                
                                                FileUpload::make('background_form')
                                                    ->label('Fondo de Formularios')
                                                    ->image()
                                                    ->disk('public')
                                                    ->visibility('public') 
                                                    ->imageEditor()
                                                    ->directory('settings/backgrounds')
                                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                                    ->maxSize(3072)
                                                    ->helperText('Imagen de fondo para pantallas de login/reservas (Máx. 3MB)')
                                                    ->columnSpanFull(),
                                            ]),
                                    ]),
                            ]),





                        // ============================================
                        // TAB 6: REDES SOCIALES
                        // ============================================
                        Tabs\Tab::make('Redes Sociales')
                            ->icon('lucide-globe')
                            ->schema([
                                Section::make('Enlaces Sociales')
                                    ->description('Conecta tus redes sociales')
                                    ->schema([
                                        Grid::make(1)
                                            ->schema([
                                                TextInput::make('facebook_url')
                                                    ->label('Facebook')
                                                    ->placeholder('https://facebook.com/tunegocio')
                                                    ->url()
                                                    ->maxLength(255)
                                                    ->prefixIcon('lucide-facebook'),
                                                
                                                TextInput::make('instagram_url')
                                                    ->label('Instagram')
                                                    ->placeholder('https://instagram.com/tunegocio')
                                                    ->url()
                                                    ->maxLength(255)
                                                    ->prefixIcon('lucide-instagram'),
                                                
                                                TextInput::make('twitter_url')
                                                    ->label('Twitter/X')
                                                    ->placeholder('https://twitter.com/tunegocio')
                                                    ->url()
                                                    ->maxLength(255)
                                                    ->prefixIcon('lucide-twitter'),
                                            ]),
                                    ]),
                            ]),

                        // ============================================
                        // TAB 7: CONFIGURACIÓN TÉCNICA
                        // ============================================
                        Tab::make('Configuración Técnica')
                            ->icon('lucide-settings')
                            ->schema([
                                // Section::make('Localización')
                                //     ->description('Configuración de zona horaria y moneda')
                                //     ->schema([
                                //         Grid::make(3)
                                //             ->schema([
                                //                 Select::make('timezone')
                                //                     ->label('Zona Horaria')
                                //                     ->options([
                                //                         'America/Santiago' => 'Chile (Santiago)',
                                //                         'America/Buenos_Aires' => 'Argentina (Buenos Aires)',
                                //                         'America/Lima' => 'Perú (Lima)',
                                //                         'America/Mexico_City' => 'México (Ciudad de México)',
                                //                         'America/Bogota' => 'Colombia (Bogotá)',
                                //                         'UTC' => 'UTC (Universal)',
                                //                     ])
                                //                     ->default('America/Santiago')
                                //                     ->searchable()
                                //                     ->required(),
                                                
                                //                 Select::make('currency')
                                //                     ->label('Moneda')
                                //                     ->options([
                                //                         'CLP' => 'CLP - Peso Chileno',
                                //                         'USD' => 'USD - Dólar Americano',
                                //                         'EUR' => 'EUR - Euro',
                                //                         'ARS' => 'ARS - Peso Argentino',
                                //                         'PEN' => 'PEN - Sol Peruano',
                                //                     ])
                                //                     ->default('CLP')
                                //                     ->required(),
                                                
                                //                 Select::make('language')
                                //                     ->label('Idioma')
                                //                     ->options([
                                //                         'es' => 'Español',
                                //                         'en' => 'Inglés',
                                //                         'pt' => 'Portugués',
                                //                     ])
                                //                     ->default('es')
                                //                     ->required(),
                                //             ]),
                                //     ]),
                                
                                Section::make('Google Maps')
                                    ->description('Integración con Google Maps para ubicación')
                                    ->schema([
                                        TextInput::make('google_maps_api_key')
                                            ->label('API Key de Google Maps')
                                            ->placeholder('AIzaSyB...')
                                            ->maxLength(255)
                                            ->password()
                                            ->revealable()
                                            ->helperText('Obtén tu API Key en console.cloud.google.com'),
                                        
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('latitude')
                                                    ->label('Latitud')
                                                    ->placeholder('-33.4569400')
                                                    ->numeric()
                                                    ->step(0.0000001),
                                                
                                                TextInput::make('longitude')
                                                    ->label('Longitud')
                                                    ->placeholder('-70.6482700')
                                                    ->numeric()
                                                    ->step(0.0000001),
                                            ]),
                                    ]),
                                
                                Section::make('Impuestos')
                                    ->schema([
                                        TextInput::make('tax_percentage')
                                            ->label('Porcentaje de IVA')
                                            ->numeric()
                                            ->minValue(0)
                                            ->maxValue(100)
                                            ->step(0.01)
                                            ->default(19.00)
                                            ->suffix('%')
                                            ->helperText('Porcentaje de impuesto aplicado'),
                                    ]),
                            ]),


                    ])
                    ->columnSpanFull(),
            ]);
    }
}
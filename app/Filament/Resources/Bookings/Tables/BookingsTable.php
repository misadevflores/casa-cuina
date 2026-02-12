<?php

namespace App\Filament\Resources\Bookings\Tables;

use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Get;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
// use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('codigo')
                    ->label('Código')
                    ->sortable()
                    ->searchable(),
                // TextColumn::make('id')
                // ->label('ID')
                // ->sortable(),
                   TextColumn::make('guest_count')
                    ->label('Comensales')
                    ->badge() // Crea el diseño de pastilla
                    ->color('gray') // Define el color fijo para todas las filas
                    ->sortable(),
                // TextColumn::make('guest_count')
                //     ->label('Número de personas')
                //      ->colors([
                //         // 'success' => true,
                //         'gray' => false,
                //     ])
                //     ->sortable(),
                TextColumn::make('booking_date')
                    ->label('Fecha ')
                    ->formatStateUsing(fn ($state) => Carbon::parse($state)->format('d/m/Y'))
                    ->sortable(),
                TextColumn::make('booking_time')
                    ->label('Hora de reserva')
                    ->time()
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Cliente')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->label('Celular')
                    ->searchable(),
                TextColumn::make('notes')
                    ->label('Notas')
                    ->limit(50),
                BadgeColumn::make('status')
                    ->label('Estado')
                    ->colors([
                        'warning' => 'pendiente',
                        'success' => 'confirmado',
                        'danger' => 'cancelado',
                    ])
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                BadgeColumn::make('in_person')
                    ->label('Tipo')
                    ->colors([
                        'success' => true,
                        'gray' => false,
                    ])
                    ->formatStateUsing(fn ($state) => $state ? 'En persona' : 'Remoto'),
                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('booking_date')
                    ->form([
                        DatePicker::make('from')
                            ->label('Desde'),
                        DatePicker::make('until')
                            ->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('booking_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('booking_date', '<=', $date),
                            );
                    }),
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'confirmado' => 'Confirmado',
                        'cancelado' => 'Cancelado',
                    ]),
                SelectFilter::make('guest_count')
                    ->label('Número de personas')
                    ->options([
                        '1' => '1',
                        '2' => '2',
                        '3' => '3',
                        '4' => '4',
                        '5' => '5',
                        '6' => '6+',
                    ])
                    // ->query(function (Builder $query, array $data): Builder {
                    //     if ($data['value'] === '6+') {
                    //         return $query->where('guest_count', '>=', 6);
                    //     }
                    //     return $query->where('guest_count', $data['value']);
                    // }),
            ])
            ->recordActions([
                ViewAction::make()->modal(),
                EditAction::make()->modal(),
            ])
            ->recordAction('view')
            ->toolbarActions([
                // CreateAction::make()->modal(),
                \Filament\Actions\Action::make('generateReport')
                    ->label('Generar Reporte General')
                    ->icon('heroicon-o-document-chart-bar')
                    ->form([
                        \Filament\Forms\Components\Select::make('report_type')
                            ->label('Tipo de Reporte')
                            ->options([
                                'month' => 'Por Mes',
                                'year' => 'Por Año',
                                'day' => 'Por Día',
                                'custom' => 'Fecha Personalizada',
                            ])
                            ->required(),
                        \Filament\Forms\Components\DatePicker::make('start_date')
                            ->label('Fecha Inicio')
                            ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('report_type') === 'custom'),
                        \Filament\Forms\Components\DatePicker::make('end_date')
                            ->label('Fecha Fin')
                            ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('report_type') === 'custom'),
                        \Filament\Forms\Components\Select::make('month')
                            ->label('Mes')
                            ->options([
                                '01' => 'Enero',
                                '02' => 'Febrero',
                                '03' => 'Marzo',
                                '04' => 'Abril',
                                '05' => 'Mayo',
                                '06' => 'Junio',
                                '07' => 'Julio',
                                '08' => 'Agosto',
                                '09' => 'Septiembre',
                                '10' => 'Octubre',
                                '11' => 'Noviembre',
                                '12' => 'Diciembre',
                            ])
                            ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('report_type') === 'month'),
                        \Filament\Forms\Components\TextInput::make('year')
                            ->label('Año')
                            ->numeric()
                            ->minValue(2020)
                            ->maxValue(2030)
                            ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => in_array($get('report_type'), ['month', 'year'])),
                        \Filament\Forms\Components\DatePicker::make('specific_date')
                            ->label('Fecha Específica')
                            ->visible(fn (\Filament\Schemas\Components\Utilities\Get $get) => $get('report_type') === 'day'),
                    ])
                    ->action(function (array $data) {
                        // Logic to generate report based on type
                        $reportType = $data['report_type'];
                        $message = 'Reporte generado exitosamente';

                        switch ($reportType) {
                            case 'month':
                                $message .= " para {$data['month']}/{$data['year']}";
                                break;
                            case 'year':
                                $message .= " para el año {$data['year']}";
                                break;
                            case 'day':
                                $message .= " para el día {$data['specific_date']}";
                                break;
                            case 'custom':
                                $message .= " del {$data['start_date']} al {$data['end_date']}";
                                break;
                        }

                        return \Filament\Notifications\Notification::make()
                            ->title('Reporte generado')
                            ->body($message)
                            ->success()
                            ->send();
                    }),
                // ExportAction::make()
                //     ->label('Exportar a Excel')
                //     ->icon('heroicon-o-arrow-down-tray'),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

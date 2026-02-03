<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BookingsExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Booking::all();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Número de personas',
            'Fecha de reserva',
            'Hora de reserva',
            'Nombre del cliente',
            'Número de teléfono',
            'Notas',
            'Estado',
            'Tipo',
            'Creado',
            'Actualizado',
        ];
    }
}

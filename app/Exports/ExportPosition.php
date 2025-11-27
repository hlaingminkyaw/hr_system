<?php

namespace App\Exports;

use App\Models\Position;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\NamedRange;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExportPosition implements FromCollection, WithHeadings, WithTitle, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
        return Position::where('is_delete','0')->get()->map(function($position) {

            return [
                'position_id' => $position->id,
                'position_name' => $position->position_name,  
            ];

        });
        
    }
    

    public function headings(): array
    {
        return [
            'ID',
            'Position Name',
        ];

    }

    public function title(): string
    {
        return 'Positions';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getProtection()->setSheet(true);
                $event->sheet->getDelegate()->getProtection()->setPassword('admin1234'); // Optional: Set a password
            },
        ];
    }
    

}

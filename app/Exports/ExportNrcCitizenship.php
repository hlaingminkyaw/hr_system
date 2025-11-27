<?php

namespace App\Exports;

use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;

class ExportNrcCitizenship implements FromArray, WithHeadings, WithTitle, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function array(): array
    {
       
        $citizens = config('nrc.citizens');

        // Prepare data for export
        $exportData = [];

        foreach ($citizens as $citizen) {
            $exportData[] = [
                
                'citizen_mm' => $citizen['citizen_mm'],
            ];
        }

        return $exportData;
    }

    public function headings(): array
    {
        return [
            
            'Citizenship Name',
        ];
    }

    public function title(): string
    {
        return 'NrcCitizenships';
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

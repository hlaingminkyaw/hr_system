<?php

namespace App\Exports;

use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExportNrcTownship implements FromArray, WithHeadings, WithTitle, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function array(): array
    {
       
        $townships = config('nrc.townships');

        // Prepare data for export
        $exportData = [];

        foreach ($townships as $township) {
            $exportData[] = [
                
                'township_mm' => $township['township_mm'],
            ];
        }

        return $exportData;
    }

    public function headings(): array
    {
        return [
            
            'Township Name',
        ];
    }

    public function title(): string
    {
        return 'NrcTownships';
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

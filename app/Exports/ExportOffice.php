<?php

namespace App\Exports;

use App\Models\Office;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\NamedRange;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class ExportOffice implements FromCollection, WithHeadings, WithTitle, WithEvents
{
    public function collection()
    {
        return Office::where('is_delete', '0')->get()->map(function ($office) {
            return [
                'office_id' => $office->id,
                'office_name' => $office->office_name,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Office Name',
        ];
    }

    public function title(): string
    {
        return 'Offices';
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

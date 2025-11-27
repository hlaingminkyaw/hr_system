<?php

namespace App\Exports;

use App\Models\Education;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;

class ExportEducation implements FromCollection, WithHeadings, WithTitle, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Education::where('is_delete', '0')->get()->map(function ($education) {
            return [
                'education_id' => $education->id,
                'education_name' => $education->education_name,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Education Name',
        ];
    }

    public function title(): string
    {
        return 'Educations';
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

<?php

namespace App\Exports;

use App\Models\Department;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\NamedRange;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;

class ExportDepartment implements FromCollection, WithHeadings, WithTitle, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
        return Department::with('office')->get()->map(function($department) {
            return [
                'department_id' => $department->id,
                'office_name' => $department->office->office_name,
                'department_name' => $department->department_name,  
            ];
        });
        
    }

    public function headings(): array
    {
        return [
            'ID',
            'Office Name',
            'Department Name',
        ];

    }

    public function title(): string
    {
        return 'Departments';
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

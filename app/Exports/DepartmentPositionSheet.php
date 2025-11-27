<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DepartmentPositionSheet implements FromCollection, WithTitle, WithHeadings
{
    protected $officeData;
    protected $officeName;

    public function __construct($officeData)
    {
        $this->officeData = $officeData;

       
        $this->officeName = $officeData->office_name; // Store office name
    }

    
    public function collection()
    {
        $data = [];
        
        foreach ($this->officeData->departments as $department) {
            foreach ($department->departmentPositions as $departmentPosition) {
                $data[] = [
                    
                    'Department Name' => $department->department_name,
                    'Position Name' => $departmentPosition->position->position_name,
                    'Default Salary' => $departmentPosition->position->default_salary,
                ];
            }
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            
            'Department Name',
            'Position Name',
            'Default Salary'
        ];
    }
    

    /**
     * @return string
     */
    public function title(): string
    {
        return  $this->officeName; // Use office name as sheet title
    }
}

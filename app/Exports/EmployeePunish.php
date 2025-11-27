<?php

namespace App\Exports;

use App\Models\EmployeePunishment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeePunish implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $employee_punish = EmployeePunishment::with('employee.office','employee.department','employee.position','punishment')
            ->get()
            ->map(function($item, $key) {
                return [
                    'No' => $key + 1,
                    'Employee Name' => $item->employee->name,
                    'Punishment Name' => $item->punishment->punishment_name,
                    'Office Name' => $item->employee->office->office_name,
                    'Department Name' => $item->employee->department->department_name,
                    'Position Name' => $item->employee->position->position_name,
                    'Start Date' => $item->start_date,
                    'End Date' => $item->end_date,
                    'Detach Amount' => $item->detach_amount,
                    'Remark' => $item->remark,
                ];
            });

        return $employee_punish;

    }   


    public function headings(): array
    {
        return [
            'No',
            'Employee Name',
            'Punishment Name',
            'Office Name',
            'Department Name',
            'Position Name',
            'Start Date',
            'End Date',
            'Detach Amount',
            'Remark'  
        ];
    }
}

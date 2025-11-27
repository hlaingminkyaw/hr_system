<?php

namespace App\Exports;

use App\Models\EmployeeInfo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ExportEmployeeInfo implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return EmployeeInfo::with('office', 'department', 'position')->get()->map(function($item, $key) {

            $formatNrc = formatNrc($item->nrc_state_region, $item->nrc_township, $item->nrc_citizenship, $item->nrc_number);

            return [
                'No' => $key + 1,
                'Staff No' => $item->employee_card_no,
                'Employee Name' => $item->name,
                'Office Name' => $item->office->office_name ?? '',
                'Department Name' => $item->department->department_name ?? '',
                'Position Name' => $item->position->position_name ?? '',
                'NRC No' => $formatNrc,
                'Phone Number' => $item->phone,
                'Father Name' => $item->father_name,
                'Gender' => $item->gender,
                'Date of Birth' => $item->date_of_birth,
                'Current Salary' => $item->employee_salary,
                
                'Join Date' => $item->join_date,
                'Vouch Employee' => $item->vouch_employee,
                'Status' => $item->status,
            ];
        });
    }

    public function headings(): array
    {
        return[
            'No',
            'Staff No',
            'Employee Name',
            'Office Name',
            'Department Name',
            'Position Name',
            'NRC No',
            'Phone Number',
            'Father Name',
            'Gender',
            'Date of Birth',
            'Current Salary',
            
            'Join Date',
            'Vouch Employee',
            'Status'
        ];
    }

   
}

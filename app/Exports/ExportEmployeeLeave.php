<?php

namespace App\Exports;

use App\Models\EmployeeLeave;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportEmployeeLeave implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
        $employee_leave = EmployeeLeave::with('employeeInfo.office', 'employeeInfo.department', 'employeeInfo.position', 'leaveType')
            ->get()
            ->map(function($item, $key) {

                $formatNrc = formatNrc($item->employeeInfo->nrc_state_region, $item->employeeInfo->nrc_township, $item->employeeInfo->nrc_citizenship, $item->employeeInfo->nrc_number);
                return [
                    'No' => $key + 1,
                    'Staff Id' => $item->employeeInfo->employee_card_no,
                    'Employee Name' => $item->employeeInfo->name,
                    'NRC' => $formatNrc,
                    'Leave Type' => $item->leaveType->leave_type_name,
                    'Office Name' => $item->employeeInfo->office->office_name,
                    'Department Name' => $item->employeeInfo->department->department_name,
                    'Position Name' => $item->employeeInfo->position->position_name,
                    'Start Date' => $item->start_date,
                    'End Date' => $item->end_date,
                    'Address live in leave days' => $item->leave_address,
                    'Reason for leave' => $item->remark,
                ];
            });

        return $employee_leave;

    }

    public function headings(): array
    {
        return [
            'No',
            'Staff Id',
            'Employee Name',
            'NRC',
            'Leave Type',
            'Office Name',
            'Department Name',
            'Position Name',
            'Start Date',
            'End Date',
            'Address live in leave days',
            'Reason for leave',
        ];
    }
}

<?php
namespace App\Exports;

use App\Models\EmployeeInfo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ActiveEmployeesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return EmployeeInfo::where('status', 'active')
            ->with(['employeeHistory.positionHistory.office', 'employeeHistory.positionHistory.department'])
            ->get()
            ->map(function ($employee) {
                return [
                    'Name' => $employee->name,
                    'Staff Card No' => $employee->employee_card_no,
                    'Position' => optional(optional(optional($employee->employeeHistory)->positionHistory)->position)->position_name,
                    'Office' => optional(optional(optional($employee->employeeHistory)->positionHistory)->office)->office_name,
                    'Department' => optional(optional(optional($employee->employeeHistory)->positionHistory)->department)->department_name,
                    'Current Salary' => $employee->employee_salary,
                    'Status' => $employee->status,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Staff Card No',
            'Position',
            'Office',
            'Department',
            'Current Salary',
            'Status',
        ];
    }
}

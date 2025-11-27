<?php

namespace App\Exports;

use App\Models\Office;
use App\Models\Department;
use App\Exports\DepartmentPositionSheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ExportDepartmentPosition implements WithMultipleSheets
{
    protected $departmentsPosition;

    public function __construct()
    {
        // Fetch departments and group by office_id
        $departments = Department::with('office', 'departmentPositions.position')
                        ->select('id', 'office_id', 'department_name')
                        ->where('is_delete', '0')
                        ->get()
                        ->groupBy('office_id');

        // Retrieve all offices and map them by their ID
        $offices = Office::select('id', 'office_name')->get()->keyBy('id');

        // Map departments to include office names
        $this->departmentsPosition = $departments->map(function ($departments, $officeId) use ($offices) {
            return (object)[
                'office_name' => $offices->get($officeId)->office_name ?? 'Unknown Office',
                'departments' => $departments
            ];
        });
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];
        
        foreach ($this->departmentsPosition as $officeData) {
            $sheets[] = new DepartmentPositionSheet($officeData);
        }

        return $sheets;
    }
}

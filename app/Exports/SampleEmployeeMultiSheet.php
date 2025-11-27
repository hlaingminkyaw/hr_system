<?php

namespace App\Exports;

use App\Exports\SampleEmployeeExcel;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SampleEmployeeMultiSheet implements WithMultipleSheets
{
    /**
    * @return array
    */
    public function sheets(): array
    {
        return [
            'Employees' => new SampleEmployeeExcel(), // Corrected the class name here
            'Offices' => new ExportOffice(),
            'Departments' => new ExportDepartment(),
            'Positions' => new ExportPosition(),
            'Educations' => new ExportEducation(),
            'NrcTownships' => new ExportNrcTownship(),
            'NrcCitizenships' => new ExportNrcCitizenship(),
            'Gender' => new ExportGender(),
        ];
    }
}
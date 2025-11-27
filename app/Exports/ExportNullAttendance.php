<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class ExportNullAttendance implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $null_attendance_data;

    public function __construct($null_attendance_data)
    {
        $this->null_attendance_data = $null_attendance_data;
    }

    public function collection()
    {
        return collect($this->null_attendance_data); // Convert array to collection if needed
    }
}

<?php

namespace App\Imports;


use Exception;
use Carbon\Carbon;
use App\Models\Office;
use App\Models\Position;
use App\Models\Education;
use App\Models\Department;
use App\Models\EmployeeInfo;
use App\Models\DepartmentPosition;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use \PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ImportEmployeeInfo implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    
    public function model(array $row)
    {
        try {

            // Ensure that column B (name) has a value before proceeding
            if (empty($row['name'])) {
                // Optionally log or handle the missing name case

                // Return null to skip this row
                return null;
            }

            $office_id = $this->checkPosition('office', $row['office_id'], $row['department_id'], $row['position_id']);
            $department_id = $this->checkPosition('department', $row['office_id'], $row['department_id'], $row['position_id']);
            $position_id = $this->checkPosition('position', $row['office_id'], $row['department_id'], $row['position_id']);

            // Check if any of the required IDs are null
            if (is_null($office_id) || is_null($department_id) || is_null($position_id)) {
                Log::warning('Missing office, department, or position ID.', ['row' => $row]);
                return null; // Skip the row if any ID is missing
            }

            $employee_info = new EmployeeInfo([
                'name' => $row['name'],
                'employee_card_no' => generate_employee_card_no(),
                'office_id' => $office_id,
                'department_id' => $department_id,
                'position_id' => $position_id,
                'education_id' => $this->getEducationId($row['education_id']),
                'nrc_state_region' => (string) $row['nrc_region_no'] ?? null,
                'nrc_township' => $row['nrc_township'] ?? null,
                'nrc_citizenship' => $row['nrc_citizen'] ?? null,
                'nrc_number' => (string) $row['nrc_no'] ?? null,
                'phone' => (string) $row['phone'] ?? null,
                'father_name' => $row['father_name'],
                'gender' => $row['gender'],
                'date_of_birth' => $this->convertExcelDate($row['date_of_birth']),
                'additional_salary' => (string) $row['additional_salary'],
                'join_date' => $row['join_date'] ? $this->convertExcelDate($row['join_date']) : null,
            ]);

            return $employee_info;

        } catch (Exception $e) {
            Log::error('Error importing employee info: ' . $e->getMessage(), [
                'row' => $row,
                'exception' => $e
            ]);

            // Optionally, return null to skip the row if an error occurs.
            return null;
        }
    }

    public function convertExcelDate($excelDate)
    {
        if (!$excelDate) {
            return null;
        }

        // Excel uses 1900 as the base date (Excel's epoch). We subtract 2 to adjust for Excel's incorrect leap year handling.
        return Carbon::createFromDate(1900, 1, 1)->addDays($excelDate - 2)->format('Y-m-d');
    }

    private function checkPosition($type, $office_name, $department_name, $position_name)
    {

        
        $department = Department::where('department_name',$department_name)->first();
        

        $office = Office::where('office_name', $office_name)->first();

        
        $position = Position::where('position_name', $position_name)->first();

        
        $check = DepartmentPosition::whereHas('department', function ($query) use ($office) {
            $query->where('office_id', $office->id);
        })
        ->where('department_id', $department->id)
        ->where('position_id', $position->id)
        ->count();

        

        if($check == 1){

            if($type == "office"){
                
                return $office->id;

            } else if($type == "department"){
                return $department->id;
            } else if($type == "position"){
                return $position->id;
            }

        } else{
            return null;
        }

    }

    private function getEducationId($education_name){

        $education = Education::where('education_name', $education_name)->first();
        return $education->id;

    }

}

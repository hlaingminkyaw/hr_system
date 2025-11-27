<?php

namespace App\Http\Controllers;

use DateTime;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportNullAttendance;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MonthlyOvertimeController extends Controller
{
    //

    public function index(){

        $employees = EmployeeInfo::where('status','active')->get();
        return view('monthly_overtime.index', compact('employees'));
    }
    public function calculateIndex(){


        
        return view('monthly_overtime.calculate_index');

    }

    public function report(Request $request)
    {
        
        // Parse the date range
        $date = explode('-', $request->date_range);

        
        $start_date = getPreviousDateIfToday(Carbon::createFromFormat('m/d/Y', trim($date[0])));
        $end_date = getPreviousDateIfToday(Carbon::createFromFormat('m/d/Y', trim($date[1])));
        
        // Fetch active employees
        if ($request->employee_card_no == "all") {
            $employees = EmployeeInfo::where('status', 'active')->get();
        } else {
            $employees = EmployeeInfo::where('employee_card_no', $request->employee_card_no)->get();
        }

        // Generate all dates in the specified range
        $all_dates = [];
        for ($date = $start_date->copy(); $date->lte($end_date); $date->addDay()) {
            $all_dates[] = $date->format('Y-m-d');
        }

        // Initialize attendance data and 'n/a' dates array
        $attendance_data = [];
         // This will store 'n/a' dates for each employee
        
        foreach ($employees as $employee) {

        
            $employee_card_no = $employee->employee_card_no;
            $employee_id = getEmployeeId($employee_card_no);
            
            // $absence_finger_data = getAbsenceFingerprintDays($employee_card_no, $start_date, $end_date);
            
            // if (!empty($absence_finger_data)) { // Check if $absence_dates is not empty
            //     insertAbsenceFingerprintDays($absence_finger_data, $employee_id);
            // }
            
            $leave_dates = employeeLeaveDays($employee_id, $start_date, $end_date)->pluck('leave_date')->toArray();
            
            $absence_dates = employeeAbsenceDays($employee_id, $start_date, $end_date)->pluck('absence_date')->toArray();

            
            $attendance_dates = employeeAttendanceDays($employee_card_no, $start_date, $end_date)->toArray();
            $public_holiday_dates = publicHolidays($start_date, $end_date)->pluck('public_holiday_date')->toArray();

            // Store attendance status for each date
            foreach ($all_dates as $date) {
                if (in_array($date, $public_holiday_dates)) {
                    $attendance_data[$employee->id][$date] = 'public_holiday';
                } elseif (in_array($date, $leave_dates)) {
                    $attendance_data[$employee->id][$date] = 'leave';
                } elseif (in_array($date, $absence_dates)) {
                    $attendance_data[$employee->id][$date] = 'absence';
                } else {
                    
                    foreach ($attendance_dates as $attendance) {
                        if ($attendance['attendance_date'] == $date) {
                            // Set the value to overtime_minutes if date matches
                            $attendance_data[$employee->id][$date] = $attendance['overtime_minutes'];
                            $found = true;
                            break;
                        }
                    }

                }
            }
            
        }

        

        // Pass data to the view, including 'n/a' dates
        return view('monthly_overtime.report', compact('employees', 'all_dates', 'attendance_data'));
    }

    public function calculate(Request $request){


        $dateParts = explode(' - ', $request->only('date_range')['date_range']);

        // Assign the start and end dates
        $start_date = DateTime::createFromFormat('m/d/Y', $dateParts[0])->format('Y-m-d');
        
        $end_date = DateTime::createFromFormat('m/d/Y', $dateParts[1])->format('Y-m-d');
        

        
        $null_attendance_data = checkNullAttendanceData($start_date, $end_date);

        
        if ($null_attendance_data->isNotEmpty()) {
            // Generate the Excel file and store it temporarily
            $fileName = 'null_attendance_data.xlsx';
            
            // Store the Excel file in the 'public/excel' directory
            Excel::store(new ExportNullAttendance($null_attendance_data), 'public/excel/' . $fileName);
            
            // Redirect to index with a success message
            return redirect()->route('monthly_overtime.calculate_index')->with('has_null_attendance', 'Download Excel');
        }
        
        calculateOvertime( $start_date, $end_date);

        return redirect()->route('monthly_overtime.calculate_index')->with('success', 'Overtime is calculated');

    }
}

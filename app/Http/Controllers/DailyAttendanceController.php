<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Shift;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;
use App\Models\EmployeeAttendance;

class DailyAttendanceController extends Controller
{
    //
    public function index(Request $request){

        // Get the filters from the request
        $filters = $request->only('attendance_date','shift');

        // Get all active employees
       
        // Use the scopeFilter to filter attendance by attendance_date
        $shifts = Shift::where('status','active')->get();
        

        $employee_attendance = null;
        
        if($filters){

            $employees = EmployeeInfo::where('status', 'active')->filter($filters)->get();

            $raw_attendance = EmployeeAttendance::filter($filters)
                ->get()
                ->keyBy('employee_card_no'); // Use employee_card_no as key for quick lookup

            $employee_attendance = $employees->map(function($employee) use ($raw_attendance, $filters) {

            $employee_card_no = $employee->employee_card_no;
            $attendance_date = $filters['attendance_date'];
            $carbon_attendance_date = Carbon::createFromFormat('Y-m-d', $filters['attendance_date']);
        
            // Check if attendance exists for this employee on the given date
            if ($raw_attendance->has($employee_card_no)) {
                $attendance = $raw_attendance[$employee_card_no];
                return [
                    'id' => $attendance->id,
                    'employee_name' => $employee->name,
                    'employee_card_no' => $employee_card_no,
                    'attendance_date' => $attendance_date,
                    'check_in_time' => $attendance->check_in_time ? date('h:i A', strtotime($attendance->check_in_time)) : "N/A",
                    'check_out_time' => $attendance->check_out_time ? date('h:i A', strtotime($attendance->check_out_time)) : "N/A",
                ];
            } 
        
            // Check if the employee is on leave
            $leave_dates = employeeLeaveDays($employee->id, $carbon_attendance_date, $carbon_attendance_date);
            if ($leave_dates->isNotEmpty()) {
                return [
                    'id' => null,
                    'employee_name' => $employee->name,
                    'employee_card_no' => $employee_card_no,
                    'attendance_date' => $attendance_date,
                    'check_in_time' => 'On Leave',
                    'check_out_time' => 'On Leave'
                ];
            }
        
            // Check if the employee is marked as absent
            $absence_dates = getAbsenceFingerprintDays($employee_card_no, $carbon_attendance_date, $carbon_attendance_date);
            if (!empty($absence_dates)) {
                return [
                    'id' => null,
                    'employee_name' => $employee->name,
                    'employee_card_no' => $employee_card_no,
                    'attendance_date' => $attendance_date,
                    'check_in_time' => 'Absent',
                    'check_out_time' => 'Absent'
                ];
            }
        
            // Default for no attendance, no leave, and no absence
            return [
                'id' => null,
                'employee_name' => $employee->name,
                'employee_card_no' => $employee_card_no,
                'attendance_date' => $attendance_date,
                'check_in_time' => 'N/A',
                'check_out_time' => 'N/A'
            ];
        });
                
                
        }
            
        return view('daily_attendance.index',compact('employee_attendance','shifts'));
          
    }

    public function edit($id){

        
        $employee_attendance = EmployeeAttendance::with('employee')->find($id);
        return view('daily_attendance.edit',compact('employee_attendance'));
    }

    public function update(Request $request, $id){
        $employee_attendance = EmployeeAttendance::find($id);

        
        if($employee_attendance){
            $employee_attendance->check_in_time = $request->check_in_time;
            $employee_attendance->check_out_time = $request->check_out_time;
            $employee_attendance->save();
        }
        return redirect()->back()->with('success',"Update Employee Attendance Data Successfull");
    }
    
}

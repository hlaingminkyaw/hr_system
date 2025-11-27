<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\EmployeeInfo;
use App\Models\Shift;
use Illuminate\Http\Request;

class MonthlyAttendanceController extends Controller
{
    //
    public function index()
    {
        //
        $employees = EmployeeInfo::where('status','active')->get();
        return view('monthly_attendance.index',compact('employees'));
        
    }


    public function report(Request $request)
    {
        // Parse the date range
        $date = explode('-', $request->date_range);
    
        $start_date = Carbon::createFromFormat('m/d/Y', trim($date[0]));
        $end_date = Carbon::createFromFormat('m/d/Y', trim($date[1]));
    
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
    
        // Initialize attendance data array
        $attendance_data = [];
    
        foreach ($employees as $employee) {
            $employee_card_no = $employee->employee_card_no;
            $employee_id = getEmployeeId($employee_card_no);
            
            $shift = Shift::find($employee->shift_id); // correct way
            // dd($shift);
           

            // ADD THIS LINE to fix missing shift issue
            if (!$shift && $employee->shift_id) {
                $shift = Shift::find($employee->shift_id);
            }
    
            // Fetch all attendances for the employee in range
            // $attendance_records = \App\Models\EmployeeAttendance::where('employee_card_no', $employee_card_no)
            //     ->whereBetween('attendance_date', [$start_date, $end_date])
            //     ->get()
            //     ->keyBy('attendance_date');
            $attendance_records = \App\Models\EmployeeAttendance::where('employee_card_no', $employee_card_no)
                    ->whereBetween('attendance_date', [$start_date, $end_date])
                    ->get()
                    ->keyBy(function($item) {
                        return Carbon::parse($item->attendance_date)->format('Y-m-d');
                    });
                // dd($attendance_records);
            // Get leave and absence dates
    
            $leave_dates = employeeLeaveDays($employee_id, $start_date, $end_date)
                ->pluck('leave_date')
                ->toArray();
    
            $absence_dates = employeeAbsenceDays($employee_id, $start_date, $end_date)
                ->pluck('absence_date')
                ->toArray();
    
            $attendance_dates = employeeAttendanceDays($employee_card_no, $start_date, $end_date)
                ->pluck('attendance_date')
                ->toArray();
    
            $public_holiday_dates = publicHolidays($start_date, $end_date)->pluck('public_holiday_date')->toArray();
    
            foreach ($all_dates as $date) {
                if (in_array($date, $public_holiday_dates)) {
                    $attendance_data[$employee->id][$date] = 'public_holiday';
                } elseif (in_array($date, $leave_dates)) {
                    $attendance_data[$employee->id][$date] = 'leave';
                } elseif (in_array($date, $absence_dates)) {
                    $attendance_data[$employee->id][$date] = 'absence';
                } elseif (in_array($date, $attendance_dates)) {
                    // Get check-in record
                    // $record = $attendance_records[$date] ?? null;
                    // $checkin_time = $record ? $record->checkin_time : null;
                    // $checkout_time = $record ? $record->checkout_time : null;
                    $record = $attendance_records[$date] ?? null;
                    $checkin_time = $record ? $record->check_in_time : null;
                    $checkout_time = $record ? $record->check_out_time : null;
                    $late_minutes = 0;
                    if ($checkin_time && $shift) {
                        $actual = Carbon::parse($checkin_time);
                        $expected = Carbon::parse($shift->check_in_time);
                        if ($actual->gt($expected)) {
                            $late_minutes = $actual->diffInMinutes($expected);
                        }
                    }
                    
                    // Store checkin time & late minutes along with status
                    $attendance_data[$employee->id][$date] = [
                        'status' => 'attend',
                        'checkin_time' => $checkin_time,
                        'checkout_time' => $checkout_time,

                        'late_minutes' => $late_minutes,
                    ];
                } else {
                    $attendance_data[$employee->id][$date] = 'n/a';
                }
            }
        }
    
        // Pass data to view
        return view('monthly_attendance.report', compact('employees', 'all_dates', 'attendance_data'));
    }
    
    
}

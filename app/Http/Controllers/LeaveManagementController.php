<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeLeave;
use App\Models\EmployeeAbsence;
use App\Models\Shift;
use App\Models\ShiftReplacement;

class LeaveManagementController extends Controller
{
    //
    public function changeAbsenceToLeave(Request $request, $id){

        $employee_absence = EmployeeAbsence::where('id', $id)->first();
        $employee_id = $employee_absence->employee_id;
        $leave_date = $employee_absence->absence_date;
       
        insertEmployeeLeave($leave_date, $employee_id);

        deleteExtraAbsenceDays($employee_id, $leave_date, $leave_date);

        return redirect()->back()->with('success',"Move to Leave Success");
    }

    public function changeAbsenceToShift($id){
        
        return view('shift_replacement.create',compact('id'));

    }

    public function saveAbsenceToShift(Request $request){
        $employee_absence = EmployeeAbsence::with('employee.employeeShift')->where('id', $request->absence_id)->first();
        
        // Check if original and replacement dates are the same
        if ($employee_absence->absence_date === $request->change_date) {
            return redirect()->back()->with('error', "Original and replacement dates cannot be the same.");
        }
    
        $employee_absence->is_replacement = true;
        $employee_absence->save();
    
        $shift_id = $employee_absence->employee->employeeShift->shift_id;
    
        ShiftReplacement::create([
            "employee_id" => $employee_absence->employee_id,
            "original_shift_id" => $shift_id,
            "replacement_shift_id" => $shift_id,
            "original_shift_date" => $employee_absence->absence_date,
            "replacement_shift_date" => $request->change_date,
        ]);
    
        return redirect()->route('employee_absence.index')->with('success', "Shift Replacement Success");
    }
    
    


    


}

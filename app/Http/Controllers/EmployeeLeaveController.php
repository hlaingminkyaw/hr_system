<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\LeaveType;
use App\Models\EmployeeInfo;

use Illuminate\Http\Request;
use App\Models\EmployeeLeave;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\ExportEmployeeLeave;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\EmployeeLeaveAttachment;

class EmployeeLeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //

        $employees = EmployeeInfo::where('status','active')->get();
        $employee_leaves = null;
        $filters = $request->only(['employee_name', 'date_range']); // Collect the necessary filters
        if($filters){
            $employee_leaves = EmployeeLeave::with('employeeInfo')->filter($filters)->paginate(10);
        }
        

        return view('employee_leave.index', compact('employee_leaves','employees'));        


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        $employees = EmployeeInfo::where('status','active')->get();
        $leave_types = LeaveType::where('is_delete', '0')->get();
        return view('employee_leave.create',compact('leave_types','employees'));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $date = explode('-', $request->leave_period);

        $startDate = Carbon::createFromFormat('m/d/Y', trim($date[0]));
        $endDate = Carbon::createFromFormat('m/d/Y', trim($date[1]));

        // Call the daysInMonth function with the parsed dates
        $allDates = daysInMonth($startDate, $endDate);
        
        // Output the result

        
        foreach($allDates as $date){

            $check = EmployeeLeave::where('leave_date',$date)->first();

            if(!$check){
                EmployeeLeave::create([
                    "employee_id" => $request->employee,
                    "leave_type_id" => $request->leave_type,
                    "leave_address" => $request->leave_address,
                    "leave_date" => $date,
                    "remark" => $request->leaveReason,
                ]);
            }

        }

        return redirect()->route('employee_leave.index')->with('success', 'create leave request');
        

    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeLeave $employeeLeave)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $employee_leave = EmployeeLeave::with('leaveAttachment')->find($id);

        $employees = EmployeeInfo::where('status','active')->get();

        $leave_types = LeaveType::where('is_delete', '0')->get();
        return view('employee_leave.edit',compact('leave_types','employees','employee_leave'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        
        EmployeeLeave::find($id)->delete();
        return redirect()->back()->with('success', "Employee Leave Delete Success");
    }

    public function exportExcel(){

        return Excel::download(new ExportEmployeeLeave, 'employee_leave.xlsx');

    }

    

}

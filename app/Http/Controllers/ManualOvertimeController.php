<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;
use App\Models\ManualOvertime;

class ManualOvertimeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $filters = $request->only('overtime_date');

        $manual_overtimes = null;
        
        if($filters){
            $manual_overtimes = ManualOvertime::with('employee')->filter($filters)->get();
        }
        
        return view('manual_overtime.index',compact('manual_overtimes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $employees = EmployeeInfo::where('status','active')->get();
        return view('manual_overtime.create',compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       

        $startTime = Carbon::parse($request->input('manual_overtime_start_time'));
        $endTime = Carbon::parse($request->input('manual_overtime_end_time'));

        // Calculate overtime in minutes
        $overtimeMinutes = $endTime->diffInMinutes($startTime);

        // Create a new record in the manual_overtimes table
        ManualOvertime::create([
            'employee_id' => $request->employee_id,
            'overtime_minutes' => $overtimeMinutes,
            'overtime_reasons' => $request->manual_overtime_reason,
            'overtime_date' => $request->manual_overtime_date
        ]);

        return redirect()->route('manual_overtime.index')->with('success', 'Manual Overtime created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ManualOvertime $manualOvertime)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManualOvertime $manualOvertime)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManualOvertime $manualOvertime)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManualOvertime $manualOvertime)
    {
        //
    }
}

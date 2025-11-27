<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Shift;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;
use App\Models\EmployeeShift;
use Illuminate\Support\Facades\Log;

class EmployeeShiftController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        // $filters = $request->only('year_month');

        $shifts = EmployeeShift::with([
            'shift',
            'employee.employeeHistory.positionHistory.office',
            'employee.employeeHistory.positionHistory.department',
            'employee.employeeHistory.positionHistory.position'
        ])
        
            ->where('active', '1')
            // ->filter($filters)
            ->paginate(100);

        return view('employee_shift.index', compact('shifts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        

    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeShift $employeeShift)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        
        //
        $shifts = Shift::where('status','active')->get();
        $current_shift = EmployeeShift::with('shift')->where('id',$id)->first();
        
        return view('employee_shift.edit',compact('current_shift','shifts'));
        
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        try {

            $check_employee_shift = EmployeeShift::where('id', $id)->first();

            if($check_employee_shift->shift_id != $request->shift){
                
                $check_employee_shift->active = 0;
                $check_employee_shift->save();

                EmployeeShift::create([
                    "employee_id" => $check_employee_shift->employee_id,
                    "shift_id" => $request->shift
                ]);
            }
            
            return redirect()->route('employee_shift.index')->with('success', 'Employee shift updated successfully');

        } catch (\Exception $e) {
            Log::error('Error occurred while updating shift: ' . $e->getMessage());
            return redirect()->route('employee_shift.index')->with('error', 'An error occurred while updating the shift. Please try again.');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeShift $employeeShift)
    {
        //
    }
}

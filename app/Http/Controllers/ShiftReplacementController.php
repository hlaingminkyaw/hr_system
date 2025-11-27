<?php

namespace App\Http\Controllers;

use App\Models\EmployeeInfo;
use Illuminate\Http\Request;
use App\Models\EmployeeAbsence;
use App\Models\ShiftReplacement;

class ShiftReplacementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $employees = EmployeeInfo::where('status', 'active')->get();
        $employee_absences = null;
        $filters = $request->only(['employee_name', 'date_range']); // Collect the necessary filters
        
        // Use the scope to filter absences
        if($filters){
            $employee_absences = EmployeeAbsence::filter($filters)->where('is_replacement','1')->paginate(10);
            
        }
        return view('shift_replacement.index', compact('employee_absences', 'employees'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        //
       

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ShiftReplacement $shiftReplacement)
    {
        //
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ShiftReplacement $shiftReplacement)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $employee_absence = EmployeeAbsence::find($id);

        $shift_replacement = ShiftReplacement::where('employee_id', $employee_absence->employee_id)
                                            ->where('original_shift_date', $employee_absence->absence_date)
                                            ->delete();
        
        $employee_absence->is_replacement = "0";  
        $employee_absence->save();
        
        return redirect()->back()->with('success', 'Delete Shift Replacmeent success');
        

    }
}

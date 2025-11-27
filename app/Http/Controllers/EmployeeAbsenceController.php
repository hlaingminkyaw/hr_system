<?php

namespace App\Http\Controllers;

use App\Models\EmployeeAbsence;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;

class EmployeeAbsenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $employees = EmployeeInfo::where('status', 'active')->get();
        $employee_absences = null;
        $filters = $request->only(['employee_name', 'date_range']); // Collect the necessary filters
        
        // Use the scope to filter absences
        if($filters){
            $employee_absences = EmployeeAbsence::with('employee')->filter($filters)->paginate(10);
        }
        

        return view('employee_absence.index', compact('employee_absences', 'employees'));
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
    public function show(EmployeeAbsence $employeeAbsence)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmployeeAbsence $employeeAbsence)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeAbsence $employeeAbsence)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeAbsence $employeeAbsence)
    {
        //
    }
}

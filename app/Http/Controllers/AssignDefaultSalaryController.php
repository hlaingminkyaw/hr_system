<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;
use App\Models\PositionHistory;
use App\Models\AssignDefaultSalary;
use App\Models\EmployeeHistory;

class AssignDefaultSalaryController extends Controller
{
    public function index()
     {
       // Fetch offices that are not deleted
        $offices = Office::where('is_delete', '0')->get();
        
        // Map through each office
        $results = $offices->map(function ($office) {
            // Group the positions by department for the current office
            $departments = PositionHistory::with('department', 'position')
                ->where('office_id', $office->id)
                ->where('status', 'active')
                ->get();
            
            // Return an associative array with office name and departments
            return [
                'office_name' => $office->office_name, // Assuming the field name is 'office_name'
                'office_id' =>  $office->id,
                'departments' => $departments,
            ];
        });

        // dd($results->toArray());

        
        
    
        // Pass the result to the view
        return view('assign_default_salary.index', compact('results'));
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
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($office_id, $department_id, $position_id)
    {
        //
        $default_salary = PositionHistory::where('office_id', $office_id)
                                                ->where('department_id', $department_id)
                                                ->where('position_id', $position_id)
                                                ->where('status','active')
                                                ->first();
        return view('assign_default_salary.edit',compact( 'office_id', 'department_id','position_id','default_salary'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $checkPositionHistory = PositionHistory::where('office_id', $request->office_id)
                            ->where('department_id', $request->department_id)
                            ->where('position_id', $request->position_id)
                            ->where('status','active')
                            ->first();

        if ($checkPositionHistory && $checkPositionHistory->default_salary != remove_commas($request->default_salary)) {

            
            $checkPositionHistory->status = "inactive";
            $checkPositionHistory->save();

            $newPositionHistory = PositionHistory::create([
                "office_id" => $request->office_id,
                "department_id" => $request->department_id,
                "position_id" => $request->position_id,
                "default_salary" => remove_commas($request->default_salary),
            ]);

            $checkEmployeeHistory = EmployeeHistory::where('position_history_id', $checkPositionHistory->id)->where('status','active')->get();


            if ($checkEmployeeHistory) {

                foreach($checkEmployeeHistory as $employee_history){

                    $employee_history->status = "inactive";
                    $employee_history->save();
    
                    EmployeeHistory::create([
                        "employee_id" => $employee_history->employee_id,
                        "position_history_id" => $newPositionHistory->id,
                        "additional_salary" => $employee_history->additional_salary,
                    ]);
                }

                
            }
        }

        return redirect()->route('assign_default_salary.index')->with('success', 'Default Salary Update Complete');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        //
    }
}

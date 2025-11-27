<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\PositionHistory;
use App\Models\AssignDepartment;

class AssignDepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offices = PositionHistory::with('office', 'department')
    ->where('status', 'active')
    ->get()
    ->groupBy('office_id')
    ->map(function ($positionHistories) {
        $firstPositionHistory = $positionHistories->first();
        $officeName = $firstPositionHistory['office']['office_name'];

        // Collect unique departments, if any
        $uniqueDepartments = $positionHistories->map(function ($positionHistory) {
            return [
                'id' => $positionHistory['id'],
                'department_name' => $positionHistory['department']['department_name'] ?? null,
            ];
        })->unique('department_name')->filter(function ($department) {
            return !is_null($department['department_name']); // Remove null departments
        });

        return [
            'office_id' => $firstPositionHistory['office']['id'],
            'office_name' => $officeName,
            'departments' => $uniqueDepartments->isNotEmpty() ? $uniqueDepartments->values() : [],
        ];
    });

    return view('assign_department.index', compact('offices'));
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
    public function edit($id)
    {
        $office_id = $id;
        $departments = Department::where('is_delete', '0')->get();
        $assign_departments = PositionHistory::where('office_id', $id)->get();
        
        // Retrieve unique department IDs from PositionHistory
        $unique_departments = $assign_departments->pluck('department_id')->unique()->toArray();
        
        return view('assign_department.edit', compact('departments', 'unique_departments', 'office_id'));
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //

       foreach($request->department_name as $department_id){

            $check = PositionHistory::where('office_id',$id)
                                    ->where('department_id',$department_id)
                                    ->first();
            if(!$check){
                
                PositionHistory::where('office_id', $id)
                                ->where('department_id',null)
                                ->where('position_id',null)
                                ->delete();

                PositionHistory::create([
                    "office_id" => $id,
                    "department_id" => $department_id,
                ]);
            }

        }

        return redirect()->back()->with('success',"Assign Department Complete");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        //
    }
}

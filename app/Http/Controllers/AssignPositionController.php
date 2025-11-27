<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Position;
use Illuminate\Http\Request;
use App\Models\AssignPosition;
use App\Models\PositionHistory;

class AssignPositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    

    /**
     * Show the form for creating a new resource.
     */

     public function index()
     {
        // Fetch offices that are not deleted
        $offices = Office::where('is_delete', '0')->get();
    
        // Map through each office
        $result = $offices->map(function ($office) {
            // Group the positions by department for the current office
            $departments = PositionHistory::with('department', 'position')
                ->where('office_id', $office->id)
                ->where('status','active')
                ->get()
                ->groupBy('department_id');
    
            // Map through the departments and format the data
        $departmentData = $departments->map(function ($positions, $departmentId) {
                // Check if department exists in position history data
                if ($positions->isNotEmpty() && $positions->first()->department) {
                    $departmentName = $positions->first()->department->department_name;
    
                    // Get unique position names
                    $positionNames = $positions->map(function ($position) {
                        return $position->position->position_name ?? 'No Position Name'; // Handle null positions
                    })->unique();
    
                    return [
                        'department_id' => $departmentId, // Include department_id in the data
                        'department_name' => $departmentName,
                        'positions' => $positionNames->values()->toArray(), // Ensure positions are an array
                    ];
                }
                return null; // Return null if department doesn't exist
            })->filter(); // Remove null values
    
            return [
                'office_id' => $office->id,
                'office_name' => $office->office_name,
                'departments' => $departmentData->values()->toArray(), // Ensure departments are an array
            ];
        });

    
        // Pass the result to the view
        return view('assign_position.index', ['offices' => $result]);
     }
     
     
     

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

    public function edit($office_id, $department_id)
    {
        $positions = Position::where('is_delete', '0')->get();
       $assign_positions = PositionHistory::where('office_id',$office_id)->where('department_id',$department_id)->get();
    //    dd($assign_positions->toArray());
       return view('assign_position.edit',compact('positions','assign_positions', 'office_id', 'department_id'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //
        
        foreach($request->position_id as $position_id){

            $check = PositionHistory::where('office_id',$request->office_id)
                                    ->where('department_id',$request->department_id)
                                    ->where('position_id',$position_id)
                                    ->first();
            if(!$check){

                PositionHistory::where('office_id',$request->office_id)
                                ->where('department_id',$request->department_id)
                                ->where('position_id',null)
                                ->delete();
                
                PositionHistory::create([
                    "office_id" => $request->office_id,
                    "department_id" => $request->department_id,
                    "position_id" => $position_id,
                ]);
            }

        }

        return redirect()->back()->with('success',"Assign Position Complete");
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        //
    }
}

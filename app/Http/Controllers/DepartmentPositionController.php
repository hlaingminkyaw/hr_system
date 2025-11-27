<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Position;
use App\Models\Department;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;
use App\Models\OfficeDepartment;
use App\Models\DepartmentPosition;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use function PHPUnit\Framework\isEmpty;

use App\Exports\ExportDepartmentPosition;
use Illuminate\Database\Migrations\DatabaseMigrationRepository;

class DepartmentPositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        
        $departments = Department::with('office', 'departmentPositions.position')
                        ->select('id', 'office_id', 'department_name')
                        ->where('is_delete', '0')
                        ->get()
                        ->groupBy('office_id');
    
        // Retrieve all offices and map them by their ID
        $offices = Office::select('id', 'office_name')->get()->keyBy('id');
        
        // Map departments to include office names
        $departmentsPosition = $departments->map(function ($departments, $officeId) use ($offices) {
            return (object)[
                'office_name' => $offices->get($officeId)->office_name ?? 'Unknown Office',
                'departments' => $departments
            ];
        });
        
        // Debug the result
       

            

        return view('department_position.index', ['departmentsPosition' => $departmentsPosition]);
        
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
    public function show(DepartmentPosition $departmentPosition)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $officeId = request()->query('office');
        
        $department = Department::find($id);

        $positions = Position::where('is_delete','0')->get();
        $assign_positions = DepartmentPosition::with('position')->where('department_id',$id)->get();

        return view('department_position.edit',compact('officeId','department','positions','assign_positions'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'position_name' => 'required',
        ]);


        try {

            $inputPositions = $request->position_name;
            $employeePositions = EmployeeInfo::where('department_id', $id)->pluck('position_id')->toArray();
        
            // Helper function to handle position updates
            
            if ($employeePositions && !checkSubset($employeePositions, $inputPositions)) {
                return redirect()->back()->with('error', 'You cannot delete a position which is used in employee info');
            }
        
            $differPositions = array_diff($inputPositions, $employeePositions);
            $existingPositions = DepartmentPosition::whereIn('position_id', $differPositions)->where('department_id', $id)->pluck('position_id')->toArray();
            $updatePositions = array_diff($differPositions, $existingPositions);
        
            if ($updatePositions) {
                $this->updatePositions($id, $updatePositions, []);
            }
        
            $leftPositions = DepartmentPosition::whereNotIn('position_id', $inputPositions)->where('department_id', $id)->pluck('position_id')->toArray();
        
            if ($leftPositions) {
                $this->updatePositions($id, [], $leftPositions);
            }
        
            return redirect()->route('department_position.index')->with('success', 'Successfully assigned position');
        } catch (\Exception $e) {
            Log::error('An error occurred at assign department position: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'Error Occur');
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DepartmentPosition $departmentPosition)
    {
        //
    }

    public function updatePositions($departmentId, $positionsToAdd, $positionsToRemove) {
        foreach ($positionsToRemove as $position) {
            DepartmentPosition::where('position_id', $position)->where('department_id', $departmentId)->delete();
        }
        foreach ($positionsToAdd as $positionId) {
            DepartmentPosition::create(['department_id' => $departmentId, 'position_id' => $positionId]);
        }
    }

    public function exportExcel(){

        return Excel::download(new ExportDepartmentPosition, 'department_position.xlsx');
        
    }
}

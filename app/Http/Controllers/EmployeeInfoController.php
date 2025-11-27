<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Office;
use App\Models\Position;
use App\Models\Education;
use App\Models\Department;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;
use App\Models\EmployeeShift;
use App\Models\EmployeeHistory;
use App\Models\PositionHistory;
use App\Models\DepartmentPosition;
use App\Models\employeeAttachment;
use Illuminate\Support\Facades\DB;
use App\Exports\ExportEmployeeInfo;
use App\Imports\ImportEmployeeInfo;
use Illuminate\Support\Facades\Log;
use App\Exports\SampleEmployeeExcel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SampleEmployeeMultiSheet;
use App\Models\EmployeeDeposit;

class EmployeeInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
        {

            $filters = $request->only('employee_name');
            
            $employeeSelects = EmployeeInfo::get();
            // dd($employeeSelects);
        
            $employees = EmployeeInfo::with(['employeeHistory.positionHistory.office','education'])
            ->filter($filters)
            ->paginate();

            
            return view('employee_info.index', compact('employees', 'employeeSelects'));

        }
        

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $departments = Department::where('is_delete',0)->get();
        $positions = Position::where('is_delete',0)->get();
        $educations = Education::where('is_delete',0)->get();
        $offices = Office::where('is_delete',0)->get();
        $employees = EmployeeInfo::with('employeeHistory.positionHistory.office','employeeHistory.positionHistory.department','employeeHistory.positionHistory.position')->where('status','active')->get();
        $shifts = Shift::where('status','active')->get();

        return view('employee_info.create',compact('departments','positions','educations','offices','employees','shifts'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());
        try {

            // dd($request->all());
            DB::beginTransaction();

            $first_nrc = $request->first_nrc;
			$second_nrc = $request->second_nrc;
			$third_nrc = $request->third_nrc;
            $nrc_number = $request->nrc_number;
            $employee_count = EmployeeInfo::count();
            $vouch_persons = [$request->vp1_name, $request->vp2_name];

            $employee = EmployeeInfo::create([

                'employee_card_no' => generate_employee_card_no(),
                'name' => $request->name,
                'date_of_birth' => $request->date_of_birth,
                'father_name' => $request->father_name,
                'nrc_state_region' => $first_nrc,
                'nrc_township' => $second_nrc,
                'nrc_citizenship' => $third_nrc,
                'nrc_number' => $nrc_number,
                'education_id' => $request->education,
                'join_date' => $request->join_date,
                'vouch_employees' => $employee_count > 2 ? json_encode($vouch_persons) : '', // Convert array to JSON string
                'phone' => $request->phone,
                'gender' => $request->gender,
                'status' => "active",
                'remark' => $request->remark
                
            ]);

            $check = DB::table('position_histories')->where('department_id', $request->department)
                                            ->where('position_id', $request->position)
                                            ->where('office_id', $request->office)
                                            ->where('status','active')
                                            ->first();

            $employee_id = $employee->id;
                    
            EmployeeHistory::create([
                "employee_id" => $employee_id,
                "position_history_id" => $check->id,
                "additional_salary" => remove_commas($request->additional_salary)
            ]);

            EmployeeShift::create([
                "employee_id" => $employee_id,
                "shift_id" => $request->shift,
            ]);

            EmployeeDeposit::create([
                "employee_id" => $employee_id,
                "amount" => $request->deposit_amount,
            ]);

            if(isset($request->nrc_front)) {
                $nrc_front = employeeAttachment::create([
                    'employee_id' => $employee->id,
                    'type' => 'pt_nrc_front',
                    'attachment' => uploadImage($request->nrc_front)
                ]);
            }
            
            if(isset($request->nrc_back)) {
                $nrc_back = employeeAttachment::create([
                    'employee_id' => $employee->id,
                    'type' => 'pt_nrc_back',
                    'attachment' => uploadImage($request->nrc_back)
                ]);
            }
            
            if(isset($request->employee_photo)) {
                $employee_photo = employeeAttachment::create([
                    'employee_id' => $employee->id,
                    'type' => 'pt_profile',
                    'attachment' => uploadImage($request->employee_photo)
                ]);
            }
            
            DB::commit();
            
        } catch (\Exception $e) {
            // dd($e);
            DB::rollback();
            Log::error('An error occurred at creating employee info: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'Error Occur');
        }

        return redirect()->route('employee.create')->with('success', 'New employee is created.');

    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeInfo $employeeInfo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $departments = Department::where('is_delete',0)->get();
        $positions = Position::where('is_delete',0)->get();
        $educations = Education::where('is_delete',0)->get();
        $offices = Office::where('is_delete',0)->get();

        $employee = EmployeeInfo::with('employeeHistory.positionHistory','employeeDeposit')->find($id);
        
       
        $employee_lists = EmployeeInfo::get();

        return view('employee_info.edit',compact('departments','positions','educations','offices','employee','employee_lists'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        
        try {

            // dd($request->all());
            DB::beginTransaction();

            $first_nrc = $request->first_nrc;
			$second_nrc = $request->second_nrc;
			$third_nrc = $request->third_nrc;
            $nrc_number = $request->nrc_number;

            $employee = EmployeeInfo::find($id);
            $employee->update([

                'name' => $request->name,
                'date_of_birth' => $request->date_of_birth,
                'father_name' => $request->father_name,
                'nrc_state_region' => $first_nrc,
                'nrc_township' => $second_nrc,
                'nrc_citizenship' => $third_nrc,
                'nrc_number' => $nrc_number,
                'education_id' => $request->education,
                'join_date' => $request->join_date,
                'phone' => $request->phone,
                'gender' => $request->gender,
                'status' => "active",
                'remark' => $request->remark
                
            ]);

           

            $employee_history = EmployeeHistory::where('employee_id', $id)->where('status','active')->first();
            
            $check_position_history = PositionHistory::where('id', $employee_history->position_history_id)
                                        ->where('status','active')
                                        ->first();

            if($check_position_history->office_id != $request->office ||
                $check_position_history->department_id != $request->department ||
                $check_position_history->position_id != $request->position || 
                $employee_history->additional_salary != remove_commas($request->additional_salary)){
               
                    $employee_history->status = 'inactive';
                    $employee_history->save();

                    $new_position_history = PositionHistory::where('office_id', $request->office)
                                                            ->where('department_id', $request->department)
                                                            ->where('position_id', $request->position)
                                                            ->where('status','active')->first();
                    
                    EmployeeHistory::create([
                        "employee_id" => $employee_history->employee_id,
                        "position_history_id" => $new_position_history->id,
                        "additional_salary" => remove_commas($request->additional_salary),
                    ]);

            }

            $check_employee_deposit = EmployeeDeposit::where('employee_id', $id)->first();

            if($check_employee_deposit){

                $check_employee_deposit->amount = $request->deposit_amount;
                $check_employee_deposit->save();

            }else{

                EmployeeDeposit::create([
                    "employee_id" => $id,
                    "amount" => $request->deposit_amount
                ]);

            }

            if(isset($request->nrc_front)) {
                $nrc_front = employeeAttachment::create([
                    'employee_id' => $id,
                    'type' => 'pt_nrc_front',
                    'attachment' => uploadImage($request->nrc_front)
                ]);
            }
            
            if(isset($request->nrc_back)) {
                $nrc_back = employeeAttachment::create([
                    'employee_id' => $id,
                    'type' => 'pt_nrc_back',
                    'attachment' => uploadImage($request->nrc_back)
                ]);
            }
            
            if(isset($request->employee_photo)) {
                $employee_photo = employeeAttachment::create([
                    'employee_id' => $id,
                    'type' => 'pt_profile',
                    'attachment' => uploadImage($request->employee_photo)
                ]);
            }
            
            DB::commit();
            
        } catch (\Exception $e) {
            // dd($e);
            DB::rollback();
            Log::error('An error occurred at creating employee info: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'Error Occur');
        }

        return redirect()->route('employee.index')->with('success', 'Employee is updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeInfo $employeeInfo)
    {
        //
    }

    public function getDepartments($officeId) {
       
        $departments = PositionHistory::with('department')
            ->where('office_id', $officeId)
            ->where('status', 'active')
            ->get(); 
    
        $departmentsDetails = $departments->map(function ($department) {
            return [
                        "id" => $department->department->id,
                        "department_name" => $department->department->department_name
                        
                ]; 
        })->unique('id'); 
    
        return response()->json($departmentsDetails);
    }
    
    public function getPositions($officeId,$departmentId){

        
        $positions = PositionHistory::with('position')
                        ->where('office_id', $officeId)
                        ->where('department_id', $departmentId)
                        ->where('status', 'active')
                        ->get(); 
        
        $positionDetails = $positions->map(function ($position) {
            return [
                        "id" => $position->position->id,
                        "position_name" => $position->position->position_name
                        
                ]; 
        })->unique('id'); 

        return response()->json($positionDetails);

    }

    public function getTownshipByRegion(Request $request, $id)
    {
        
        
        // Retrieve townships from the configuration
        $townships = config('nrc.townships');

        // Retrieve townships from the configuration
        $townships = config('nrc.townships');

        // Filter townships based on the selected region_id
        $filteredTownships = array_filter($townships, function ($township) use ($id) {
            return $township['region_id'] == $id;
        });

        // Pluck only the township_mm (names) if needed
        $townshipNames = array_column($filteredTownships, 'township_mm');

        // Return the filtered townships as a JSON response
        return response()->json($townshipNames);
     
    }

    public function getDefaultSalary($officeId, $departmentId, $positionId){

        $default_salary = PositionHistory::where('office_id', $officeId)
                        ->where('department_id', $departmentId)
                        ->where('position_id', $positionId)
                        ->where('status', 'active')
                        ->first();


        return response()->json($default_salary->default_salary);

    }

    public function exportExcel()
    {
        return Excel::download(new ExportEmployeeInfo, 'employee_info.xlsx');
    }

    public function sampleImportExcel(){

        return Excel::download(new SampleEmployeeMultiSheet, 'sample_employee_excel.xlsx');

    }

    public function importExcel(Request $request){

        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        // Import the data
        Excel::import(new ImportEmployeeInfo, $request->file('file'));

        // Redirect or return a response
        return back()->with('success', 'Employee information imported successfully!');

    }

    public function changeInactive(Request $request, $employee_id){
        $employee = EmployeeInfo::find($employee_id);
       
        if ($employee) {
            // Set the employee's status to inactive
            $employee->status = 'inactive';
            $employee->save();
    
            // Redirect back with a success message
            return redirect()->back()->with('success', 'Employee has been set to inactive.');
        }
    
        // Redirect back with an error message if employee not found
        return redirect()->back()->with('error', 'Employee not found.');
    }

    public function changeActive(Request $request, $employee_id){

        $employee = EmployeeInfo::find($employee_id);
        if ($employee) {
            // Set the employee's status to inactive
            $employee->status = 'active';
            $employee->save();
    
            // Redirect back with a success message
            return redirect()->back()->with('success', 'Employee has been set to active.');
        }
    
        // Redirect back with an error message if employee not found
        return redirect()->back()->with('error', 'Employee not found.');
    }

        public function blacklist($employee_id)
    {
        $employee = EmployeeInfo::findOrFail($employee_id);
        $employee->blacklist = 'active';
        $employee->save();

        return back()->with('success', 'Employee has been blacklisted.');
    }

    public function removeBlacklist($employee_id)
    {
        $employee = EmployeeInfo::findOrFail($employee_id);
        $employee->blacklist = 'inactive'; // or null, depending on your logic
        $employee->save();

        return back()->with('success', 'Employee has been removed from the blacklist.');
    }
        
}

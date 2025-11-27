<?php

namespace App\Http\Controllers;

use App\Models\Punishment;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;

use App\Exports\EmployeePunish;
use App\Models\EmployeePunishment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\EmployeePunishmentAttachment;

class EmployeePunishmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $employee_punishments = EmployeePunishment::with('employee.employeeHistory.positionHistory.department','employee.employeeHistory.positionHistory.office','employee.employeeHistory.positionHistory.department','punishment')->get();

        
        return view('employee_punish.index',compact('employee_punishments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $punishments = Punishment::where('is_delete',0)->get();
        $employees = EmployeeInfo::get();

        

        return view('employee_punish.create',compact('punishments','employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        // dd($request->all());
        
        $request->validate([

            'employee' => 'required',
            'attachment' => 'mimes:png,jpg,jpeg,pdf|nullable',
            'punishment' => 'required|exists:punishments,id',
            'date_range' => 'required',
            
        ]);

        
        DB::beginTransaction();

        try {

            $split_date = explode("-", $request->date_range);
            $start_date = date('Y-m-d', strtotime(trim($split_date[0])));
            $end_date = date('Y-m-d', strtotime(trim($split_date[1])));

            

            $employee_punishment = EmployeePunishment::create([
                
                'employee_id' => $request->employee,
                'punishment_id' => $request->punishment,
                'detach_amount' => $request->detach,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'remark' => $request->remark,

            ]);

            // if ($request->attachment) {
            //     $fileName = uploadImage($request->attachment);
            //     EmployeePunishmentAttachment::create([
            //         'employee_punishment_id' => $employee_punishment->id,
            //         'attachments' => $fileName 
            //     ]);
            // }

            DB::commit();

            return redirect()->route('employee_punish.index')->with('success', 'Successfully created');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('An error occurred at creating employee punishment: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'Error encounter');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeePunishment $employeePunishment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $employee_punish = EmployeePunishment::with('employee')->where('id',$id)->first();
        
        $punishments = Punishment::where('is_delete',0)->get();
        $employees = EmployeeInfo::get();

        return view('employee_punish.edit',compact('punishments','employees','employee_punish'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([

            'employee' => 'required',
            'attachment' => 'mimes:png,jpg,jpeg,pdf|nullable',
            'punishment' => 'required|exists:punishments,id',
            'date_range' => 'required',
            
        ]);

        
        DB::beginTransaction();

        try {

            $split_date = explode("-", $request->date_range);
            $start_date = date('Y-m-d', strtotime(trim($split_date[0])));
            $end_date = date('Y-m-d', strtotime(trim($split_date[1])));

            
            $employee_punishment = EmployeePunishment::find($id)->update([
                
                'employee_id' => $request->employee,
                'punishment_id' => $request->punishment,
                'detach_amount' => $request->detach,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'remark' => $request->remark,

            ]);

            // if ($request->attachment) {
            //     $fileName = uploadImage($request->attachment);
            //     EmployeePunishmentAttachment::create([
            //         'employee_punishment_id' => $id,
            //         'attachments' => $fileName 
            //     ]);
            // }

            DB::commit();

            return redirect()->route('employee_punish.index')->with('success', 'Successfully updated');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('An error occurred at updating employee punishment: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'Error encounter');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeePunishment $employeePunishment)
    {
        //
    }

    public function exportExcel(){
       
        return Excel::download(new EmployeePunish, 'employee_punish.xlsx');
        
    }
}

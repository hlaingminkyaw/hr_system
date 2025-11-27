<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\PositionHistory;
use App\Exports\ExportDepartment;
use App\Models\DepartmentPosition;
use Maatwebsite\Excel\Facades\Excel;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $departments = Department::where('is_delete','0')->get();
        return view('department.index',compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('department.create');

    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'departmentName' => 'required|string|max:255',
        ]);

        Department::create([
            "department_name" => $request->departmentName,
        ]);

        return redirect()->route('department.index')->with('success', 'New department created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $department = Department::find($id);

        return view('department.edit', compact('department'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
            'departmentName' => 'required|string|max:255',
        ]);

        Department::where('id',$id)->update([
            "department_name" => $request->departmentName,
        ]);

        return redirect()->route('department.index')->with('success', 'New department updated.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $count_department = PositionHistory::where('department_id',$id)->where('status','active')->first();
        
        if(!$count_department){

            Department::where('id',$id)->update([
                "is_delete" => '1',
                "deleted_at" => now(),
            ]);

            return redirect()->back()->with('success', 'This Department is deleted');
        }else{

            return redirect()->back()->with('error', 'This Department is currently used');

        }

       

    }

    public function exportExcel(){

        return Excel::download(new ExportDepartment, 'department.xlsx');

    }
}

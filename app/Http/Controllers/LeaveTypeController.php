<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;
use App\Models\EmployeeLeave;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $leaveTypes = LeaveType::where("is_delete", 0)->get();
        return view('leave_type.index', compact('leaveTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('leave_type.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'leaveTypeName' => 'required|string|max:255',
        ]);

        LeaveType::create([
            "leave_type_name" => $request->leaveTypeName,
        ]);

        return redirect()->route('leave_type.index')->with('success', 'New leave type created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(LeaveType $leaveType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $leave_type = LeaveType::find($id);

        return view('leave_type.edit', compact('leave_type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
            'leaveTypeName' => 'required|string|max:255',
        ]);

        LeaveType::where('id',$id)->update([
            "leave_type_name" => $request->leaveTypeName,
        ]);

        return redirect()->route('leave_type.index')->with('success', 'New leave type updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $count_leave_type = EmployeeLeave::where('leave_type_id',$id)->first();
        
        if(!$count_leave_type){

            LeaveType::where('id',$id)->update([
                "is_delete" => '1',
                "deleted_at" => now(),
            ]);

            return redirect()->back()->with('success', 'This Leave Type is deleted');
        }else{

            return redirect()->back()->with('error', 'This Leave Type is already used');

        }
    }
}

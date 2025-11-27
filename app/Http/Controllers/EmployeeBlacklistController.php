<?php

namespace App\Http\Controllers;

use App\Models\EmployeeBlacklist;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class EmployeeBlacklistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = EmployeeInfo::with([
            'employeeHistory.positionHistory.office',
            'employeeHistory.positionHistory.department'
        ])
        ->where('blacklist', 'active')
        ->latest();
    
        if ($request->filled('employee_id')) {
            $query->where('id', $request->employee_id);
        }
    
        $blacklists = $query->get(); // This contains blacklisted employees + their relationships
    
        $employees = EmployeeInfo::orderBy('name')->get(); // For the filter dropdown
    
        return view('employee_blacklist.index', compact('blacklists', 'employees'));
    }
    

    


    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $employees = EmployeeInfo::where('status', 'active')->get(); // or all if needed
    return view('employee_blacklist.create', compact('employees'));
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employee_infos,id',
            'reason' => 'nullable|string'
        ]);
    
        try {
            DB::beginTransaction();
    
            EmployeeBlacklist::create([
                'employee_id' => $request->employee_id,
                'reason' => $request->reason
            ]);
    
            // Optional: you can also mark the employee as inactive or blacklisted
            EmployeeInfo::where('id', $request->employee_id)->update([
                'status' => 'blacklisted'
            ]);
    
            DB::commit();
    
            return redirect()->route('employee_blacklist.index')->with('success', 'Employee has been blacklisted.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to blacklist employee. ' . $e->getMessage());
        }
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

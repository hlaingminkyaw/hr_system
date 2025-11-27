<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Shift;
use Illuminate\Http\Request;
use App\Models\EmployeeShift;
use Illuminate\Support\Facades\Log;

class ShiftController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $shifts = Shift::where('status','active')->get();
        return view('shift.index',compact('shifts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('shift.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validate the request data
            $request->validate([
                'shiftName' => 'required|string|max:255',
                'checkinTime' => 'required|date_format:H:i',
                'checkoutTime' => 'required|date_format:H:i|after:checkinTime',
            ]);
    
            // Create the shift
            Shift::create([
                'shift_name' => $request->shiftName,
                'check_in_time' => Carbon::createFromFormat('H:i', $request->checkinTime)->format('H:i:s'),
                'check_out_time' => Carbon::createFromFormat('H:i', $request->checkoutTime)->format('H:i:s')
            ]);
    
            return redirect()->route('shift.index')->with('success', "Shift created successfully");
        } catch (\Exception $e) {
            // Handle the exception and return an error message
            return redirect()->back()->with('error', "Shift creation failed: " . $e->getMessage());
        }
    }
    


    /**
     * Display the specified resource.
     */
    public function show(Shift $shift)
    {
        //
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $shift = Shift::find($id);
        return view('shift.edit',compact('shift'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'shiftName' => 'required|string|max:255',
            ]);
        
            // Parse check-in and check-out times
            $checkInTime = Carbon::createFromFormat('H:i', $request->checkInTime)->format('H:i:s');
            $checkOutTime = Carbon::createFromFormat('H:i', $request->checkOutTime)->format('H:i:s');
        
            // Update the shift
            Shift::findOrFail($id)->update([
                'shift_name' => $request->shiftName,
                'check_in_time' => $checkInTime,
                'check_out_time' => $checkOutTime
            ]);
        
            return redirect()->back()->with('success', "Shift updated successfully");
        } catch (\Exception $e) {
            // Handle the exception and log the error
            Log::error("Error updating shift with ID $id: " . $e->getMessage());
        
            return redirect()->back()->with('error', "An error occurred while updating the shift: " . $e->getMessage());
        }
    }
    


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        //
        $count_shift = EmployeeShift::where('shift_id',$id)->where('active','1')->first();
        
        if(!$count_shift){

            Shift::where('id',$id)->update([
                "status" => 'inactive',
            ]);

            return redirect()->back()->with('success', 'This Shift is deleted');
        }else{

            return redirect()->back()->with('error', 'This Shift is currently used');

        }
    }
}

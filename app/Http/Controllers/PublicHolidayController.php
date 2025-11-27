<?php

namespace App\Http\Controllers;

use App\Models\PublicHoliday;
use Illuminate\Http\Request;

class PublicHolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $public_holiday = PublicHoliday::where('status','active')->get();
        return view('public_holiday.index',compact('public_holiday'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('public_holiday.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'public_holiday_name' => 'required|string|max:255',
            'public_holiday_date' => 'required|date',
        ]);

        // Check if the public holiday date already exists
        if ($this->holidayDateExists($request->public_holiday_date)) {
            return redirect()->route('public_holiday.index')->with('error', 'Public Holiday with this date already exists.');
        }

        // Create the new public holiday
        PublicHoliday::create([
            'public_holiday_name' => $request->public_holiday_name,
            'public_holiday_date' => $request->public_holiday_date,
        ]);

        return redirect()->route('public_holiday.index')->with('success', 'Public Holiday created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(PublicHoliday $publicHoliday)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        
        $public_holiday = PublicHoliday::find($id);
        return view('public_holiday.edit',compact('public_holiday'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //

        $public_holiday = PublicHoliday::find($id);

        if($request->public_holiday_date == $public_holiday->public_holiday_date){
            return redirect()->route('public_holiday.index')->with('success', 'Public Holiday updated successfully.');
        } 

        if($this->holidayDateExists($request->public_holiday_date)){
            return redirect()->route('public_holiday.index')->with('error', 'Public Holiday already exist.');
        }
        
        PublicHoliday::where('id',$id)->update([
            "public_holiday_name" => $request->public_holiday_name,
            "public_holiday_date" => $request->public_holiday_date,
        ]);

        return redirect()->route('public_holiday.index')->with('success', 'Public Holiday updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        
        $public_holiday = PublicHoliday::find($id);
        
        if($public_holiday){

            PublicHoliday::where('id',$id)->update([
                "status" => 'inactive',
            ]);

            return redirect()->back()->with('success', 'This Public Holiday is deleted');
            
        }
    }

    private function holidayDateExists($date)
    {
        return PublicHoliday::where('public_holiday_date', $date)->where('status','active')->exists();
    }
    
}

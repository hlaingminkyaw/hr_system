<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $educations = Education::where('is_delete', '0')->get();

        return view('education.index', compact('educations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        return view('education.create');
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'educationName' => 'required|string|max:255',
        ]);

        Education::create([
            "education_name" => $request->educationName,
        ]);

        return redirect()->route('education.index')->with('success', 'New education created.');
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
        $education = Education::find($id);

        return view('education.edit', compact('education'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $validatedData = $request->validate([
            'educationName' => 'required|string|max:255',
        ]);

        Education::where('id',$id)->update([
            "education_name" => $request->educationName,
        ]);

        return redirect()->route('education.index')->with('success', 'New education updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $count_employee = EmployeeInfo::where('education_id',$id)->where('status','active')->first();
        
        if(!$count_employee){

            Education::where('id',$id)->update([
                "is_delete" => '1',
                "deleted_at" => now(),
            ]);

            return redirect()->back()->with('success', 'This Education is deleted');
        }else{

            return redirect()->back()->with('error', 'This Education is currently used');

        }
    }
}
